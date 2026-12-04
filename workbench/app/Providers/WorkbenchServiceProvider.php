<?php

namespace Workbench\App\Providers;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\Server;
use Dedoc\Scramble\Support\RouteInfo;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use RuntimeException;
use Workbench\App\Http\Middleware\SignInWorkbenchUser;
use Workbench\App\Models\User;
use Workbench\App\OpenApi\ResourceResponses;

class WorkbenchServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Serve demo assets from the public disk (linked by the build), with
        // host-relative URLs so they load on whatever port `serve` picks.
        config()->set('showroom.media.disk', 'public');
        config()->set('filesystems.disks.public.url', '/storage');

        // The API signs in through Passport (`auth:api`), as in a host that
        // followed the README's install: the `api` guard on the `passport`
        // driver, over the workbench's users.
        config()->set('auth.guards.api', ['driver' => 'passport', 'provider' => 'users']);
        config()->set('auth.providers.users.model', User::class);

        // Scramble, which writes openapi.json, reads only the workbench's
        // config file: every key is set there, whichever provider merges
        // first.
        config()->set('scramble', array_replace(
            (array) config('scramble', []),
            require dirname(__DIR__, 2).'/config/scramble.php',
        ));

        // Scramble reads model columns when their tables exist, so a migrated
        // workbench database would change the export. `scramble:export`
        // always reads an empty one, as tests/OpenApi does.
        if ($this->app->runningConsoleCommand('scramble:export')) {
            config()->set('database.connections.openapi', [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ]);
            config()->set('database.default', 'openapi');
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Keep the workbench user signed in whatever URL is opened first.
        $this->callAfterResolving(HttpKernel::class, function (HttpKernel $kernel): void {
            if ($kernel instanceof Kernel) {
                $kernel->appendMiddlewareToGroup('web', SignInWorkbenchUser::class);
                $kernel->appendMiddlewareToGroup('api', SignInWorkbenchUser::class);
            }
        });

        if (! $this->app->runningUnitTests()) {
            self::ensurePassportKeys();
        }

        $this->configureOpenApi();
    }

    /**
     * Passport's keys, as `passport:keys` writes them, made on the first boot
     * of a fresh workbench: the `api` guard cannot be built without them.
     */
    private static function ensurePassportKeys(): void
    {
        $private = Passport::keyPath('oauth-private.key');
        $public = Passport::keyPath('oauth-public.key');

        if (file_exists($private) && file_exists($public)) {
            return;
        }

        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        $details = $key === false ? false : openssl_pkey_get_details($key);

        if ($key === false || $details === false || ! openssl_pkey_export($key, $pem) || ! is_string($pem) || ! is_string($details['key'] ?? null)) {
            throw new RuntimeException('The workbench could not make Passport\'s keys: '.openssl_error_string());
        }

        file_put_contents($private, $pem);
        file_put_contents($public, $details['key']);
        chmod($private, 0600);
        chmod($public, 0600);
    }

    /**
     * Name each operation after its route (`showroom.stats.show`), write the
     * success responses Scramble cannot infer through `persist()`, and serve
     * the document from the relative `/showroom`, so no host or port is
     * baked into openapi.json.
     */
    private function configureOpenApi(): void
    {
        Scramble::configure()
            ->withOperationTransformers(function (Operation $operation, RouteInfo $routeInfo): void {
                $operation->setOperationId((string) $routeInfo->route->getName());
            })
            ->withOperationTransformers(ResourceResponses::class)
            ->withDocumentTransformers(function (OpenApi $openApi): void {
                $openApi->servers = [Server::make('/'.config('scramble.api_path'))];
            });
    }
}
