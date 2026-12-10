<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Event;
use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\Showroom\Domains\Catalog\Actions\ShowSettingsSummaryAction;
use RefactorCircus\Showroom\Domains\Catalog\Events\SettingsSummaryShowingActionEvent;
use RefactorCircus\Showroom\Domains\Catalog\Events\SettingsSummaryShownActionEvent;
use RefactorCircus\Showroom\Domains\Catalog\Resources\SettingsSummaryResource;

it('sums up the shipped configuration', function (): void {
    config()->set('showroom.authorization.enabled', true);

    expect(app(ShowSettingsSummaryAction::class)->execute())->toBe([
        'authorization' => true,
        'routes' => ['enabled' => true, 'prefix' => 'showroom', 'middleware' => ['api', 'auth:api']],
        'mcp' => [
            'web' => ['enabled' => true, 'route' => 'mcp/showroom', 'middleware' => ['api', 'auth:api']],
            'local' => ['enabled' => false, 'handle' => 'showroom'],
        ],
        'pagination' => ['per_page' => 25, 'max_per_page' => 100],
    ]);
});

it('casts every value, as the package reads it, rather than passing config through', function (): void {
    config()->set('showroom.authorization', ['enabled' => 'off']);
    config()->set('showroom.routes', ['enabled' => 'maybe', 'prefix' => 42, 'middleware' => 'api', 'extra' => 'dropped']);
    config()->set('showroom.mcp', ['web' => ['enabled' => 'false', 'route' => 'mcp/catalog', 'middleware' => ['auth:sanctum', 7]]]);
    config()->set('showroom.pagination', ['per_page' => '30', 'max_per_page' => 'many']);

    expect(app(ShowSettingsSummaryAction::class)->execute())->toBe([
        // Switches read env strings as booleans; one that reads as neither,
        // or is absent, keeps its default (routes on, local MCP off).
        'authorization' => false,
        // Route middleware as Keystone reads it: not a list, so the default.
        'routes' => ['enabled' => true, 'prefix' => '42', 'middleware' => ['api', 'auth:api']],
        'mcp' => [
            'web' => ['enabled' => false, 'route' => 'mcp/catalog', 'middleware' => ['auth:sanctum']],
            'local' => ['enabled' => false, 'handle' => ''],
        ],
        // A number that is no number falls back to the default, as listings do.
        'pagination' => ['per_page' => 30, 'max_per_page' => 100],
    ]);
});

it('reports the route middleware the routes run behind: a list of names as set, anything else as the default', function (): void {
    $package = app(PackageRegistry::class)->get('showroom');

    config()->set('showroom.routes.middleware', ['api', 'auth:sanctum']);

    expect(app(ShowSettingsSummaryAction::class)->execute()['routes']['middleware'])->toBe(['api', 'auth:sanctum'])
        ->and($package->routeMiddleware())->toBe(['api', 'auth:sanctum']);

    config()->set('showroom.routes.middleware', 'api');

    expect(app(ShowSettingsSummaryAction::class)->execute()['routes']['middleware'])->toBe(['api', 'auth:api'])
        ->and($package->routeMiddleware())->toBe(['api', 'auth:api']);

    $this->getJson('/showroom/settings-summary')
        ->assertOk()
        ->assertJsonPath('data.routes.middleware', ['api', 'auth:api']);
});

it('reads a published v2.0 config whose authorization is a plain bool', function (): void {
    config()->set('showroom.authorization', false);

    expect(app(ShowSettingsSummaryAction::class)->execute()['authorization'])->toBeFalse();

    config()->set('showroom.authorization', true);

    expect(app(ShowSettingsSummaryAction::class)->execute()['authorization'])->toBeTrue();
});

it('answers the summary through its resource unchanged', function (): void {
    $summary = app(ShowSettingsSummaryAction::class)->execute();

    expect((new SettingsSummaryResource($summary))->resolve(request()))->toBe($summary);
});

it('fires the showing and shown events around the read', function (): void {
    Event::fake([SettingsSummaryShowingActionEvent::class, SettingsSummaryShownActionEvent::class]);

    $summary = app(ShowSettingsSummaryAction::class)->execute();

    Event::assertDispatched(SettingsSummaryShowingActionEvent::class);
    Event::assertDispatched(SettingsSummaryShownActionEvent::class, fn (SettingsSummaryShownActionEvent $event): bool => $event->summary === $summary);
});
