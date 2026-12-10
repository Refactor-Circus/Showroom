<?php

declare(strict_types=1);

use Laravel\Mcp\Server\Registrar;
use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\Keystone\Testing\ConfigShape;
use RefactorCircus\Showroom\Domains\Attribute\Mcp\Tools\ListAttributesTool;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel;
use RefactorCircus\Showroom\ShowroomServiceProvider;
use Workbench\App\Models\User;

it('ships the shared suite config sections, in order, on by default', function (): void {
    ConfigShape::assertFollowsSuitePattern('showroom', dirname(__DIR__, 2).'/config/showroom.php');
});

it('turns local MCP on only under APP_ENV=local', function (string $env, bool $local): void {
    $previous = getenv('APP_ENV');
    putenv('APP_ENV='.$env);
    $_ENV['APP_ENV'] = $_SERVER['APP_ENV'] = $env;

    try {
        $config = require dirname(__DIR__, 2).'/config/showroom.php';
    } finally {
        putenv($previous === false ? 'APP_ENV' : 'APP_ENV='.$previous);
        unset($_ENV['APP_ENV'], $_SERVER['APP_ENV']);
    }

    expect($config['mcp']['local']['enabled'])->toBe($local)
        ->and($config['mcp']['web']['enabled'])->toBeTrue()
        ->and($config['routes']['enabled'])->toBeTrue()
        ->and($config['authorization']['enabled'])->toBeTrue()
        ->and($config['transfers']['enabled'])->toBeTrue();
})->with([
    'local' => ['local', true],
    'production' => ['production', false],
]);

it('switches transfers with transfers.enabled, before the Impex settings, and ships no impex.enabled', function (): void {
    $config = require dirname(__DIR__, 2).'/config/showroom.php';
    $sections = array_keys($config);

    expect($config['transfers'])->toBe(['enabled' => true])
        ->and($config['impex'])->not->toHaveKey('enabled')
        ->and(array_search('transfers', $sections, true))->toBe(array_search('impex', $sections, true) - 1);
});

it('registers the API routes and the web MCP server by default, and no local server outside local', function (): void {
    $mcp = app(Registrar::class);

    expect(route('showroom.attributes.index'))->toEndWith('/showroom/attributes')
        ->and($mcp->getWebServer('mcp/showroom'))->not->toBeNull()
        ->and($mcp->getLocalServer('showroom'))->toBeNull();
});

it('registers the local MCP server once mcp.local.enabled is on', function (): void {
    config()->set('showroom.mcp.local.enabled', true);

    $provider = new class(app()) extends ShowroomServiceProvider
    {
        public function mcp(): void
        {
            $this->registerMcpServer();
        }
    };
    $provider->mcp();

    expect(app(Registrar::class)->getLocalServer('showroom'))->not->toBeNull();
});

it('checks abilities by default, and lets any signed-in caller through once authorization is off', function (): void {
    config()->set('showroom.authorization', (require dirname(__DIR__, 2).'/config/showroom.php')['authorization']);
    $ann = User::forceCreate(['name' => 'Ann', 'email' => 'ann@example.test', 'password' => 'x']);
    AttributeModel::factory()->create(['code' => 'name']);

    expect(app(PackageRegistry::class)->get('showroom')->authorizes())->toBeTrue();

    $this->actingAs($ann, 'api')->getJson('/showroom/attributes/name')->assertForbidden();
    mcpTool(ListAttributesTool::class)->assertHasErrors(['Unauthorized.']);

    config()->set('showroom.authorization.enabled', false);

    $this->actingAs($ann, 'api')->getJson('/showroom/attributes/name')->assertOk();
    mcpTool(ListAttributesTool::class)->assertOk();
});
