<?php

declare(strict_types=1);

use Laravel\Ai\Contracts\Tool as AgentTool;
use Laravel\Ai\Tools\Request;
use Laravel\Mcp\Server\Transport\FakeTransporter;
use RefactorCircus\Cortex\Domains\ConcreteServer\Actions\CreateMcpInstructionVersionAction;
use RefactorCircus\Cortex\Domains\ConcreteServer\Data\CreateMcpInstructionVersionData;
use RefactorCircus\Cortex\Domains\ConcreteServer\Services\McpServerRegistry;
use RefactorCircus\Cortex\Domains\Tool\Actions\CreateToolDescriptionVersionAction;
use RefactorCircus\Cortex\Domains\Tool\Data\CreateToolDescriptionVersionData;
use RefactorCircus\Cortex\Domains\Tool\Services\ToolRegistry;
use RefactorCircus\Cortex\Facades\Cortex;
use RefactorCircus\Keystone\Packages\PackageRegistry;
use RefactorCircus\Showroom\Domains\Attribute\Mcp\Tools\ListAttributesTool;
use RefactorCircus\Showroom\Mcp\ShowroomServer;

/*
 * Cortex 4 picks Showroom up on its own from Keystone's package registry:
 * Showroom calls nothing of Cortex's, and `showroom.cortex.*` decides what is
 * offered. Keen, loaded by the base TestCase, gives Showroom's server its
 * history tool, and Cortex 4 reads it from the server's context.
 * Cortex names each package tool `{key}__{tool}` for its agents (D-008), so
 * Showroom's channel and transfer tools never collide with Impex's or
 * Roster's; `showroom.cortex.tools` and published descriptions use the bare
 * name.
 */

it('registers the MCP server with Cortex, with its declared instructions', function (): void {
    $servers = app(McpServerRegistry::class);

    expect($servers->has('showroom'))->toBeTrue()
        ->and($servers->get('showroom'))->toBe(ShowroomServer::class)
        ->and($servers->defaultInstructions('showroom'))->toStartWith('Manage the Showroom product catalog');
});

it('offers every declared Showroom tool to Cortex agents as showroom__{tool}, tagged showroom', function (): void {
    $tools = app(ToolRegistry::class);

    $names = array_map(fn (string $class): string => 'showroom__'.app($class)->name(), ShowroomServer::TOOLS);

    // 84 declared tools; the history tool is Keen's, not declared here.
    expect(ShowroomServer::TOOLS)->toHaveCount(84)
        ->and($names)->not->toContain('showroom__list-showroom-history-tool')
        ->and(array_values(array_diff($names, $tools->names())))->toBe([])
        ->and($tools->get('showroom__list-attributes-tool'))->toBeInstanceOf(AgentTool::class);

    $untagged = array_values(array_filter($names, fn (string $name): bool => ! in_array('showroom', $tools->tagsFor($name), true)));

    $skipped = array_filter(Cortex::packages()->skipped(), fn (array $entry): bool => $entry['package'] === 'showroom');

    expect($untagged)->toBe([])
        ->and($skipped)->toBe([]);
});

it('offers agents the history tool Showroom\'s server adds, and not once showroom.keen.history.mcp is off', function (): void {
    expect(app(ToolRegistry::class)->names())->toContain('showroom__list-showroom-history-tool');

    config()->set('showroom.keen.history.mcp', false);
    app()->forgetInstance(ToolRegistry::class);

    expect(app(ToolRegistry::class)->names())->not->toContain('showroom__list-showroom-history-tool');
});

it('offers only the tools listed in config', function (): void {
    config()->set('showroom.cortex.tools', ['list-attributes-tool', 'show-attribute-tool']);
    app()->forgetInstance(ToolRegistry::class);

    $tools = app(ToolRegistry::class);

    expect($tools->has('showroom__list-attributes-tool'))->toBeTrue()
        ->and($tools->has('showroom__show-attribute-tool'))->toBeTrue()
        ->and($tools->has('showroom__create-attribute-tool'))->toBeFalse();
});

it('serves the instructions published in Cortex', function (): void {
    app(CreateMcpInstructionVersionAction::class)->execute('showroom', new CreateMcpInstructionVersionData(content: 'Never delete attributes.', publish: true));

    expect((new ShowroomServer(new FakeTransporter))->createContext()->instructions)->toBe('Never delete attributes.');
});

it('serves tool descriptions published in Cortex, to MCP clients and agents alike', function (): void {
    app(CreateToolDescriptionVersionAction::class)->execute('list-attributes-tool', new CreateToolDescriptionVersionData(content: 'List the attributes of our storefront catalog.', publish: true));

    expect(app(ListAttributesTool::class)->description())->toBe('List the attributes of our storefront catalog.')
        ->and(app(ToolRegistry::class)->get('showroom__list-attributes-tool')->description())->toBe('List the attributes of our storefront catalog.');
});

it('lets an agent call a Showroom tool with its arguments', function (): void {
    // The tool takes its own request class; without the arguments it could
    // not look the attribute up at all.
    $result = (string) app(ToolRegistry::class)->get('showroom__show-attribute-tool')->handle(new Request(['attribute' => 'missing']));

    expect($result)->toContain('Not found.');
});

it('stays out of Cortex when turned off', function (): void {
    app(CreateMcpInstructionVersionAction::class)->execute('showroom', new CreateMcpInstructionVersionData(content: 'Never delete attributes.', publish: true));
    app(CreateToolDescriptionVersionAction::class)->execute('list-attributes-tool', new CreateToolDescriptionVersionData(content: 'List the attributes of our storefront catalog.', publish: true));

    $integration = Cortex::packages()->for(app(PackageRegistry::class)->get('showroom'));

    expect($integration->active())->toBeTrue();

    config()->set('showroom.cortex.enabled', false);
    app()->forgetInstance(ToolRegistry::class);

    expect($integration->active())->toBeFalse()
        ->and($integration->instructions())->toBeNull()
        ->and($integration->description('list-attributes-tool'))->toBeNull()
        ->and(app(ToolRegistry::class)->names())->not->toContain('showroom__list-attributes-tool');
});
