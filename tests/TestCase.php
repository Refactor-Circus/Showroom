<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Tests;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Support\Facades\Http;
use Laravel\Mcp\Server\McpServiceProvider;
use Laravel\Passport\PassportServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use RefactorCircus\Impex\ImpexServiceProvider;
use RefactorCircus\Keen\KeenServiceProvider;
use RefactorCircus\Showroom\ShowroomServiceProvider;
use ReflectionClass;
use RuntimeException;

abstract class TestCase extends Orchestra
{
    /**
     * The RSA key pair Passport signs and checks access tokens with, made
     * once per process (`passport:keys` writes one to storage/).
     *
     * @var array{private: string, public: string}|null
     */
    private static ?array $passportKeys = null;

    /**
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            PassportServiceProvider::class,
            McpServiceProvider::class,
            ImpexServiceProvider::class,
            // Showroom requires Keen, which records its changes and serves
            // its history, as in every host.
            KeenServiceProvider::class,
            ShowroomServiceProvider::class,
        ];
    }

    /**
     * The API's routes sit behind `auth:api` (Passport). Surface tests run
     * with authorization off and test behaviour, not sign-in, so each test
     * starts signed in to the `api` guard as a caller with no user record:
     * the API answers as it did for a guest under the old `['api']` default,
     * and nothing is recorded as its author. Tests of sign-in use
     * `actingAs()` or `asGuest()`.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // No test reaches the network: an HTTP call without a fake fails.
        Http::preventStrayRequests();

        $this->app?->make(AuthFactory::class)->guard('api')->setUser(new GenericUser(['id' => null]));
    }

    /**
     * Sign the user in as a host's browser is: to the session and, through
     * the Passport cookie Atrium's page sets, to the API's `api` guard. A
     * named guard signs in to that guard alone.
     *
     * @param  string|null  $guard
     */
    public function be(Authenticatable $user, $guard = null): static
    {
        parent::be($user, $guard);

        if ($guard === null) {
            $this->app?->make(AuthFactory::class)->guard('api')->setUser($user);
        }

        return $this;
    }

    /**
     * Call the API as a guest: no one signed in to the `api` guard.
     */
    public function asGuest(): static
    {
        $this->app?->make(AuthFactory::class)->guard('api')->forgetUser();

        return $this;
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        // Passport's install: the API's `auth:api` guard on the `passport`
        // driver, and the keys `passport:keys` would write.
        $keys = self::passportKeys();
        $app['config']->set('auth.guards.api', ['driver' => 'passport', 'provider' => 'users']);
        $app['config']->set('passport.private_key', $keys['private']);
        $app['config']->set('passport.public_key', $keys['public']);
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing.foreign_key_constraints', true);
        // Surface tests cover behaviour; PolicyTest turns authorization on.
        $app['config']->set('showroom.authorization.enabled', false);
        $app['config']->set('cache.default', 'array');
        // Index syncs and value purges run inline, so tests see their effect.
        $app['config']->set('queue.default', 'sync');
        // laravel/scout is a dev dependency, so the default would pick it.
        $app['config']->set('showroom.search.engine', 'database');
    }

    protected function defineDatabaseMigrations(): void
    {
        // Laravel's own migrations give the policy tests a real user to act as.
        $this->loadLaravelMigrations();

        $this->loadMigrationsFrom(dirname(__DIR__).'/database/migrations');

        // Impex's and Keen's tables, from wherever Composer installed them.
        $this->loadMigrationsFrom(self::packagePath(ImpexServiceProvider::class).'/database/migrations');
        $this->loadMigrationsFrom(self::packagePath(KeenServiceProvider::class).'/database/migrations');
    }

    /**
     * The root folder of the package a provider class (in its `src/`) ships in.
     *
     * @param  class-string  $provider
     */
    private static function packagePath(string $provider): string
    {
        return dirname((string) (new ReflectionClass($provider))->getFileName(), 2);
    }

    /**
     * @return array{private: string, public: string}
     */
    private static function passportKeys(): array
    {
        if (self::$passportKeys !== null) {
            return self::$passportKeys;
        }

        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        $details = $key === false ? false : openssl_pkey_get_details($key);

        if ($key === false || $details === false || ! openssl_pkey_export($key, $private) || ! is_string($private) || ! is_string($details['key'] ?? null)) {
            throw new RuntimeException('Could not make an RSA key pair for Passport: '.openssl_error_string());
        }

        return self::$passportKeys = ['private' => $private, 'public' => $details['key']];
    }
}
