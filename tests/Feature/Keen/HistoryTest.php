<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Mcp\Server\Transport\FakeTransporter;
use RefactorCircus\Keen\Facades\Keen;
use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\Showroom\Domains\Product\Models\ProductModel;
use RefactorCircus\Showroom\Mcp\ShowroomServer;
use RefactorCircus\Showroom\ShowroomServiceProvider;
use Workbench\App\Models\User;

/*
 * Showroom serves its history through Keen: its provider registers
 * `GET /showroom/history` (`showroom.history.index`) in Showroom's route
 * group with `Keen::historyRoutes()`, and ShowroomServer adds Keen's
 * `list-showroom-history-tool` to its tool search with
 * `Keen::historyTools()`, each while its `showroom.keen.history.*` flag is
 * on. Its provider hands Keen the rule that decides who may read it.
 */

function historyReader(string $email): User
{
    return User::forceCreate(['name' => 'Reader', 'email' => $email, 'password' => 'x']);
}

it('lets Keen decide its history with the rule its provider registers from boot()', function (): void {
    $source = (string) file_get_contents((string) (new ReflectionClass(ShowroomServiceProvider::class))->getFileName());

    expect(Keen::decidesHistory('showroom'))->toBeTrue()
        ->and($source)->toContain("Keen::authorizeHistory('showroom'")
        ->and($source)->not->toMatch('/->\s*authorizeHistory\s*\(/');
});

it('serves showroom.history.index at /showroom/history behind Showroom\'s route middleware', function (): void {
    $route = Route::getRoutes()->getByName('showroom.history.index');

    expect(route('showroom.history.index'))->toEndWith('/showroom/history')
        ->and($route?->gatherMiddleware())->toBe(app(PackageRegistry::class)->get('showroom')->routeMiddleware());
});

it('offers its history over the API and MCP while Showroom audits', function (): void {
    $this->actingAs(historyReader('reader@example.test'));
    $this->postJson('/showroom/products', ['identifier' => 'TEE'])->assertCreated();

    expect(Keen::audits('showroom'))->toBeTrue()
        ->and(showroomToolSearch('list-showroom-history-tool'))->toContain('list-showroom-history-tool');

    /** @var list<array{source: string}> $entries */
    $entries = $this->getJson(route('showroom.history.index'))
        ->assertOk()
        ->assertJsonStructure(['data', 'next_cursor'])
        ->json('data');

    expect($entries)->not->toBeEmpty()
        ->and(array_values(array_unique(array_column($entries, 'source'))))->toBe(['showroom']);

    $tool = showroomHistoryTool();

    expect($tool)->not->toBeNull();

    // assertStructuredContent's closure form works on laravel/mcp 1.0.1, the
    // lowest supported release; assertStructuredContentStructure came later.
    mcpTool($tool)->assertOk()->assertStructuredContent(
        fn (AssertableJson $json): AssertableJson => $json->hasAll(['data', 'next_cursor']),
    );
});

it('offers no history once showroom.audit.enabled is off', function (): void {
    config()->set('showroom.audit.enabled', false);

    $this->getJson(route('showroom.history.index'))->assertNotFound();

    expect(Keen::audits('showroom'))->toBeFalse()
        ->and(showroomToolSearch('list-showroom-history-tool'))->not->toContain('list-showroom-history-tool')
        ->and(showroomHistoryTool())->toBeNull();
});

it('offers the history tool only while showroom.keen.history.mcp is the boolean true', function (mixed $flag): void {
    config()->set('showroom.keen.history.mcp', $flag);

    expect(showroomToolSearch('list-showroom-history-tool'))->not->toContain('list-showroom-history-tool');
})->with([false, 'true', 1, null]);

it('adds the history tool once however often the context is built', function (): void {
    $server = new ShowroomServer(new FakeTransporter);
    $server->createContext();
    $server->createContext();

    expect(array_count_values(showroomToolSearch('history'))['list-showroom-history-tool'] ?? 0)->toBe(1);
});

describe('with authorization on', function (): void {
    beforeEach(function (): void {
        config()->set('showroom.authorization.enabled', true);
    });

    it('refuses one product\'s history to a reader of the history who may not view the product', function (): void {
        $product = ProductModel::factory()->create(['identifier' => 'TEE']);
        $reader = historyReader('history@example.test');
        grantShowroom($reader, 'showroom.history.view');

        $path = '/showroom/history?subject_type=showroom_product&subject_id='.$product->getKey();

        $this->actingAs($reader)->getJson($path)->assertForbidden();

        grantShowroom($reader, 'showroom.products.view');

        $this->actingAs($reader)->getJson($path)->assertOk();
    });

    it('refuses the whole history without showroom.history.view, however much else the user may do', function (): void {
        $user = historyReader('manager@example.test');
        grantShowroom($user, 'showroom.products.view', 'showroom.products.update');

        $this->actingAs($user)->getJson('/showroom/history')->assertForbidden();
    });
});
