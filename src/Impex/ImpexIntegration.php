<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Impex;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use RefactorCircus\Impex\Domains\Flow\Services\FlowRegistry;
use RefactorCircus\Impex\Domains\Flow\Support\Flow;
use RefactorCircus\Impex\Domains\Run\Enums\RunTrigger;
use RefactorCircus\Impex\Domains\Run\Models\RunModel;
use RefactorCircus\Impex\Domains\Subscription\Services\StreamRegistry;
use RefactorCircus\Impex\Impex;
use RefactorCircus\Keystone\Features\Features;
use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException;
use RefactorCircus\Showroom\Impex\Flows\ExportProductsFlow;
use RefactorCircus\Showroom\Impex\Flows\FeedFlow;
use RefactorCircus\Showroom\Impex\Flows\ImportProductsFlow;
use RefactorCircus\Showroom\Impex\Flows\UpsertAttributeOptionsFlow;
use RefactorCircus\Showroom\Impex\Flows\UpsertOwnersFlow;
use RefactorCircus\Showroom\Impex\Flows\UpsertProductsFlow;
use RefactorCircus\Showroom\Impex\Webhooks\CaptureProductChanges;
use RefactorCircus\Showroom\Impex\Webhooks\ProductScopeMatcher;
use RefactorCircus\Showroom\Impex\Webhooks\ProductSnapshots;
use RefactorCircus\Showroom\Impex\Webhooks\ProductStream;
use RefactorCircus\Showroom\Impex\Webhooks\TopicMap;

/**
 * Registers Showroom's flows with Impex, which Showroom requires.
 *
 * Imports, exports, feeds and product webhooks run through Impex while
 * the `transfers` feature is on. Off, none of them can be started and
 * starting a run throws TransfersDisabledException.
 */
final class ImpexIntegration
{
    public const string IMPORT = 'showroom:import-products';

    public const string UPSERT = 'showroom:upsert-products';

    public const string UPSERT_OWNERS = 'showroom:upsert-owners';

    public const string UPSERT_ATTRIBUTE_OPTIONS = 'showroom:upsert-attribute-options';

    public const string EXPORT = 'showroom:export-products';

    public function __construct(
        private readonly Application $app,
        private readonly Config $config,
        private readonly PackageRegistry $packages,
        private readonly Features $features,
    ) {}

    /**
     * Whether Showroom runs imports, exports and feeds for the signed-in
     * user: the `transfers` feature, on by default. A published 2.x config
     * whose `showroom.impex.enabled` is false keeps them off too (D-004).
     */
    public function enabled(): bool
    {
        return $this->allowed() && $this->packages->get('showroom')->active('transfers');
    }

    /**
     * Whether to register what runs through Impex. With Pennant that is
     * always, and the features are asked again wherever one is used.
     */
    public function registers(): bool
    {
        return $this->allowed() && $this->features->registers('showroom.transfers');
    }

    /**
     * Register the flows as the registry is first built, so an application
     * that never runs one pays nothing — and its own `impex.flows` config
     * still wins for any slug.
     */
    public function register(): void
    {
        if (! $this->registers()) {
            return;
        }

        $this->app->afterResolving(FlowRegistry::class, function (FlowRegistry $flows): void {
            $flows->registerMany($this->flows(), when: fn (): bool => app(self::class)->enabled());
        });

        $this->registerWebhooks();
    }

    /**
     * Whether published products are offered to subscribers as a stream: the
     * `webhooks` feature, with `transfers` on for everyone.
     * Off by default: once on, every product write is compared with what
     * subscribers last saw, which is work worth doing only when someone
     * subscribes.
     */
    public function webhooks(): bool
    {
        $package = $this->packages->get('showroom');

        return $this->allowed() && $package->activeFor('transfers', null) && $package->active('webhooks');
    }

    private function allowed(): bool
    {
        return $this->config->get('showroom.impex.enabled') !== false;
    }

    /**
     * Register the product stream with Impex, and report product changes to
     * it. Every outgoing push, feed and webhook then goes through Impex and
     * lands in its ledger.
     */
    private function registerWebhooks(): void
    {
        if (! $this->features->registers('showroom.webhooks')) {
            return;
        }

        $this->app->singleton(TopicMap::class);
        $this->app->singleton(ProductSnapshots::class);
        $this->app->singleton(ProductScopeMatcher::class);

        $this->app->afterResolving(StreamRegistry::class, function (StreamRegistry $streams): void {
            /** @var class-string<ProductStream> $stream */
            $stream = $this->config->get('showroom.impex.webhooks.stream_class', ProductStream::class);

            $streams->register($stream, when: fn (): bool => app(self::class)->webhooks());
        });

        $this->app->make(Dispatcher::class)->subscribe(CaptureProductChanges::class);
    }

    /**
     * @return array<string, class-string<Flow>>
     */
    public function flows(): array
    {
        $flows = [
            self::IMPORT => ImportProductsFlow::class,
            self::UPSERT => UpsertProductsFlow::class,
            self::UPSERT_OWNERS => UpsertOwnersFlow::class,
            self::UPSERT_ATTRIBUTE_OPTIONS => UpsertAttributeOptionsFlow::class,
            self::EXPORT => ExportProductsFlow::class,
        ];

        /** @var array<string, mixed> $feeds */
        $feeds = (array) $this->config->get('showroom.impex.feeds', []);

        foreach (array_keys($feeds) as $name) {
            $flows[FeedFlow::PREFIX.$name] = FeedFlow::class;
        }

        return $flows;
    }

    /**
     * Start a run of one of Showroom's flows.
     *
     * @param  array<int|string, mixed>  $arguments
     *
     * @throws TransfersDisabledException
     */
    public function start(string $slug, array $arguments, RunTrigger $trigger = RunTrigger::Api): RunModel
    {
        if (! $this->enabled()) {
            throw TransfersDisabledException::make();
        }

        return $this->app->make(Impex::class)->run($slug, $arguments, $trigger, tags: ['showroom' => 'true']);
    }
}
