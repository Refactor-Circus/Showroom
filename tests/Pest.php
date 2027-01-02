<?php

declare(strict_types=1);

use Illuminate\Contracts\Auth\Authenticatable;
use Laravel\Mcp\Request;
use Laravel\Mcp\Server\Testing\TestResponse;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\SearchTools;
use Laravel\Mcp\Server\Transport\FakeTransporter;
use RefactorCircus\Keen\Facades\Keen;
use RefactorCircus\Keystone\Authorization\Contracts\Permissions;
use RefactorCircus\Keystone\Testing\FakePermissions;
use RefactorCircus\Keystone\Testing\McpTools;
use RefactorCircus\Keystone\Testing\Parity;
use RefactorCircus\Showroom\Mcp\ShowroomServer;
use RefactorCircus\Showroom\Support\Authorization\ShowroomAbilities;
use RefactorCircus\Showroom\Tests\CortexTestCase;
use RefactorCircus\Showroom\Tests\HistoryOffTestCase;
use RefactorCircus\Showroom\Tests\OpenApiTestCase;
use RefactorCircus\Showroom\Tests\PennantTestCase;
use RefactorCircus\Showroom\Tests\RenamedTablesTestCase;
use RefactorCircus\Showroom\Tests\TestCase;
use Workbench\App\Models\User;

uses(TestCase::class)->in('Feature', 'Unit');
uses(PennantTestCase::class)->in('Pennant');
uses(CortexTestCase::class)->in('Cortex');
uses(RenamedTablesTestCase::class)->in('Modes/RenamedTables');
uses(HistoryOffTestCase::class)->in('Modes/HistoryOff');
uses(OpenApiTestCase::class)->in('OpenApi');

/**
 * Call a catalog tool as an MCP client does, through tool search, with its
 * answer checked against the tool's output schema. A tool another package
 * adds to the server, such as Keen's history tool, is given as an instance.
 *
 * @param  class-string<Tool>|Tool  $tool
 * @param  array<string, mixed>  $arguments
 */
function mcpTool(string|Tool $tool, array $arguments = []): TestResponse
{
    return McpTools::call(ShowroomServer::class, $tool, $arguments);
}

/**
 * The names of the tools ShowroomServer's `search_tools` finds for the
 * query, as an MCP client searching its catalog is offered them.
 *
 * @return list<string>
 */
function showroomToolSearch(string $query): array
{
    $search = (new ShowroomServer(new FakeTransporter))->createContext()->tools()
        ->first(fn (Tool $tool): bool => $tool instanceof SearchTools);

    if (! $search instanceof SearchTools) {
        throw new RuntimeException('ShowroomServer offers no search_tools entry point.');
    }

    /** @var array{tools: list<array{name: string}>} $found */
    $found = json_decode((string) $search->handle(new Request(['query' => $query, 'limit' => 50]))->content(), true, 512, JSON_THROW_ON_ERROR);

    return array_column($found['tools'], 'name');
}

/**
 * Keen's `list-showroom-history-tool`, which ShowroomServer adds while
 * Showroom audits and `showroom.keen.history.mcp` is on, or null. Found by name, so no test
 * names Keen's own class.
 */
function showroomHistoryTool(): ?Tool
{
    foreach (Keen::historyTools('showroom') as $tool) {
        if ($tool->name() === 'list-showroom-history-tool') {
            return $tool;
        }
    }

    return null;
}

/**
 * Grant the user Showroom abilities through Keystone's in-memory
 * permissions, installed on first use: the ones named, or every Showroom
 * ability when none is.
 */
function grantShowroom(Authenticatable $user, string ...$abilities): FakePermissions
{
    $permissions = app(Permissions::class);
    $fake = $permissions instanceof FakePermissions ? $permissions : FakePermissions::install();

    foreach ($abilities === [] ? array_keys(ShowroomAbilities::ABILITIES) : $abilities as $ability) {
        $fake->grant($user, $ability);
    }

    return $fake;
}

/**
 * A signed-up user, Ann, who holds every Showroom ability: the catalog
 * manager the bundled policies let do anything, for tests that turn
 * authorization on and restrict one thing.
 */
function catalogManager(): User
{
    $user = User::forceCreate(['name' => 'Ann', 'email' => 'ann@example.test', 'password' => 'x']);

    grantShowroom($user);

    return $user;
}

/**
 * Actions deliberately missing from a surface, and why.
 *
 * Every use case must be reachable from the HTTP API and MCP. An Action
 * counts as reachable when its class name appears in that surface's request
 * classes.
 *
 * @var array<string, array<int, string>>
 */
const PARITY_EXCEPTIONS = [
    // Batch upserts run through the Impex import flows; their own HTTP and
    // MCP endpoints are out of scope (bulk import readiness spec).
    'UpsertProductsAction' => ['http', 'mcp'],
    // The same for owners (batch owner upsert spec).
    'UpsertOwnersAction' => ['http', 'mcp'],
    // The same for attribute options (batch attribute option upsert).
    'UpsertAttributeOptionsAction' => ['http', 'mcp'],
    // The settings summary describes host configuration for an admin panel
    // and adds nothing for an MCP client (D-006).
    'ShowSettingsSummaryAction' => ['mcp'],
];

/**
 * Actions missing from a surface, keyed by surface.
 *
 * @return array<string, array<int, string>>
 */
function parityGaps(): array
{
    $root = dirname(__DIR__).'/src';

    return Parity::gaps($root.'/Domains/*/Actions/*.php', [
        'http' => $root.'/Domains/*/Http/Requests/*.php',
        'mcp' => $root.'/Domains/*/Mcp/Requests/*.php',
    ], PARITY_EXCEPTIONS);
}
