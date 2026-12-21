# Keen 4 history and lock refresh

## Goal
Showroom runs on Keen 4.0 and serves its history on its own API and MCP server behind per-surface flags, with a refreshed local lock.

## Acceptance criteria
1. `composer.json` requires `refactor-circus/keen` `^4.0`; the refreshed lock installs Keen 4 and `laravel/framework` satisfying `^13.46`.
2. `config/showroom.php` has `keen.history.routes` / `.mcp`, default `true`, coerced from env; both documented on the configuration page.
3. With the routes flag on, `showroom.history.index` is at `/showroom/history` behind Showroom's route middleware.
4. With the routes flag off at boot, no history route is registered.
5. Tool search finds `list-showroom-history-tool` once while the MCP flag is the boolean `true` and Showroom audits; never otherwise.
6. Transfer tools still drop out while Impex transfers are off.
7. History authorization is unchanged.
8. Cortex no longer offers the history tool; no test or source uses McpHooks.
9. The test base refuses stray HTTP requests.
10. Docs describe the change; `openapi.json` matches a fresh export.

## Design
- Config `keen.history.{routes,mcp}` under the Audit banner.
- `ShowroomServiceProvider::boot()`: `loadApiRoutesFrom(fn () => Keen::historyRoutes('showroom'))`.
- `ShowroomServer::createContext()`: `[ToolSearch::class => [...$declaredOrWithoutTransfers, ...Keen::historyTools('showroom')]]`.
- Tests: `HistoryOffTestCase` mode (registered in phpunit.xml.dist); flag cases in Feature/Keen/HistoryTest; helper reads `Keen::historyTools()` not `McpHooks`.

## Out of scope
- Cortex picking up context-only tools.
- Release numbering.
- Pushing or publishing.

## Risks and open questions
- Cortex 3.2 and Impex 3.0.2 require `keen ^3.0`; the committed manifest resolves from VCS only once both release Keen-4-compatible versions.
