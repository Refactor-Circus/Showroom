<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use RefactorCircus\Keen\Facades\Keen;
use RefactorCircus\Keystone\Auth\Authorizer;
use RefactorCircus\Keystone\Authorization\Abilities;
use RefactorCircus\Keystone\Packages\Package;
use RefactorCircus\Keystone\Support\PackageServiceProvider;
use RefactorCircus\Showroom\Domains\DomainServiceProvider;
use RefactorCircus\Showroom\Impex\ImpexIntegration;
use RefactorCircus\Showroom\Mcp\ShowroomServer;
use RefactorCircus\Showroom\Support\Authorization\ShowroomAbilities;
use RefactorCircus\Showroom\Support\RecordLookup;

class ShowroomServiceProvider extends PackageServiceProvider
{
    /**
     * Describe Showroom to the shared refactor-circus/keystone runtime. Every base
     * class finds the package through it, and the helpers below read the
     * `showroom.*` config keys it names. Showroom serves its history through
     * Keen, and Cortex offers Showroom to its agents on its own; `boot()`
     * tells Keen who may read the history.
     */
    protected function definition(): Package
    {
        return Package::make('showroom', 'RefactorCircus\\Showroom')
            ->label('Showroom')
            ->server(ShowroomServer::class)
            ->authorization()
            ->feature('api', config: 'routes.enabled', default: true)
            ->feature('mcp', config: 'mcp.web.enabled', default: true)
            ->feature('history.api', config: 'keen.history.routes', default: false, strict: true)
            ->feature('history.mcp', config: 'keen.history.mcp', default: false, strict: true)
            ->feature('cortex', config: 'cortex.enabled', default: true, everyone: true)
            ->feature('transfers', config: 'transfers.enabled', default: true)
            ->feature('webhooks', config: 'impex.webhooks.enabled', default: false, everyone: true, strict: true)
            ->feature('keen', config: 'audit.enabled', default: true, everyone: true)
            ->feature('spotlight', config: 'spotlight.enabled', default: true);
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/showroom.php', 'showroom');

        $this->registerPackage();

        $this->app->singleton(Showroom::class);

        $this->app->register(DomainServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // A lookup key that is neither `id` nor `slug` fails here, not on the first request.
        $this->app->make(RecordLookup::class)->assertConfigured();

        $this->registerRecordBindings();

        // Imports, exports and feeds are Impex flows.
        $this->app->make(ImpexIntegration::class)->register();

        ShowroomAbilities::define($this->app->make(Abilities::class));

        // Showroom serves its history through Keen and decides who may read it.
        $this->registerHistoryRule();
        $this->loadApiRoutesFrom(static function (): void {
            Keen::historyRoutes('showroom');
        });

        $this->registerPolicies();

        // Missing records on Showroom's routes answer a plain "Not found.", as its tools do.
        $this->registerNotFoundResponses();

        $this->registerMcpServer();

        $this->loadTranslationsFrom(__DIR__.'/../lang', 'showroom');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/showroom.php' => config_path('showroom.php'),
        ], ['showroom', 'showroom-config']);

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/showroom'),
        ], ['showroom', 'showroom-lang']);

        $this->publishesMigrations([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['showroom', 'showroom-migrations']);
    }

    /**
     * Hand Keen the rule that decides who may read Showroom's history, which
     * Showroom serves through it (`GET {prefix}/history`,
     * `list-showroom-history-tool`) while Showroom audits and its
     * `showroom.keen.history.*` flags are on.
     */
    private function registerHistoryRule(): void
    {
        Keen::authorizeHistory('showroom', $this->allowsHistory(...));
    }

    /**
     * Who may read Showroom's history: `showroom.history.view`, and `view` on
     * the record asked about (`viewAny` on its class once it is gone), if any.
     *
     * @param  Model|class-string<Model>|null  $subject
     */
    private function allowsHistory(?Authenticatable $user, Model|string|null $subject): bool
    {
        $authorizer = Authorizer::for($this->package());

        if (! $authorizer->allows($user, 'showroom.history.view')) {
            return false;
        }

        return $subject === null || $authorizer->can($user, $subject instanceof Model ? 'view' : 'viewAny', $subject);
    }

    /**
     * Bind `{product}` and `{owner}` on Showroom's API routes
     * through RecordLookup: by the configured key, or the key the request
     * asks for with `?by=`. The binding runs before the request is
     * validated, so an invalid `by` answers 422 here, before the action.
     *
     * A host route with a parameter of the same name is left to Laravel's
     * own binding.
     */
    private function registerRecordBindings(): void
    {
        $router = $this->app->make(Router::class);

        foreach (['product' => 'products', 'owner' => 'owners'] as $parameter => $subject) {
            $router->bind($parameter, function (string $value, Route $route) use ($subject): mixed {
                if (! str_starts_with((string) $route->getControllerClass(), __NAMESPACE__.'\\')) {
                    return $value;
                }

                $by = RecordLookup::by($this->app->make(Request::class)->query('by'));

                return $this->app->make(RecordLookup::class)->resolve($subject, $value, $by);
            });
        }
    }
}
