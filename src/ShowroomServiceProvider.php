<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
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
     * `showroom.*` config keys it names.
     *
     * The shared history route and tool need `showroom.history.view`, and
     * `view` (or `viewAny`) on the record asked about, if any.
     */
    protected function definition(): Package
    {
        $package = Package::make('showroom', 'RefactorCircus\\Showroom')
            ->label('Showroom')
            ->server(ShowroomServer::class)
            ->authorization();

        return $package->authorizeHistory(function (?Authenticatable $user, Model|string|null $subject) use ($package): bool {
            $authorizer = Authorizer::for($package);

            if (! $authorizer->allows($user, 'showroom.history.view')) {
                return false;
            }

            return $subject === null || $authorizer->can($user, $subject instanceof Model ? 'view' : 'viewAny', $subject);
        });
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

        // Cortex is optional: agents get the Showroom tools only when it is loaded.
        $this->registerCortex();

        // Impex is optional too: imports, exports and feeds are its flows.
        $this->app->make(ImpexIntegration::class)->register();

        ShowroomAbilities::define($this->app->make(Abilities::class));

        $this->registerPolicies();

        // Missing records on Showroom's routes answer a plain "Not found.", as its tools do.
        $this->registerNotFoundResponses();

        $this->registerMcpServer();

        // GET {prefix}/history: Showroom's audit entries, with refactor-circus/keen.
        $this->loadHistoryRoutes();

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
