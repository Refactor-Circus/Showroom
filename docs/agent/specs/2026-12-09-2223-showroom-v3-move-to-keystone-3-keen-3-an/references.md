# References

## Upstream v3 builds (open PRs, worktrees beside this one)

| Location | Relevance |
| --- | --- |
| `Keystone--2026-12-09-1718-keystone-v3-keep-only-generic-helpers/UPGRADE.md`, `CHANGELOG.md` (Unreleased) | Removed APIs and package steps 1 to 9. Also `Package::routeMiddleware()`, and `McpTools::call()` now taking a tool instance. |
| `Keen--2026-12-09-1728-keen-v3-own-audit-and-serve-every-packag/UPGRADE.md`, `src/Keen.php`, `src/Facades/Keen.php` | The mapping table: `Keen::audits()`, `Keen::authorizeHistory()`, `RefactorCircus\Keen\Audit\AuditHooks`, `RefactorCircus\Keen\Contracts\UnauditedActionEvent` and `NullAuditTrail` (Keen does not bind it). |
| `Cortex--2026-12-09-1729-cortex-v3-pull-suite-packages-audit-thro/UPGRADE.md` ("Suite packages") | `Cortex::packages()->for($package)` replaces `CortexIntegration::for()`; CortexTest changes. |
| `Cortex--…/src/CortexServiceProvider.php` | Example of `Keen::authorizeHistory()` and `AuditHooks` labels in a v3 provider. |
| `Cortex--…/tests/TestCase.php` | Loads `KeenServiceProvider` and Keen's migrations, through `ReflectionClass`, not a vendor path. |

## Showroom code that changes (main, v2.1.0)

| Location | Change |
| --- | --- |
| `src/ShowroomServiceProvider.php` | `definition()` loses `authorizeHistory()`. `boot()` drops `registerCortex()` and `loadHistoryRoutes()` and adds `Keen::authorizeHistory('showroom', …)`. |
| `src/Domains/{Asset,Association,Attribute,Category,Channel,Family,Flag,Owner,Workflow}/*ServiceProvider.php` (9 files) | Import Keen's `AuditHooks`; guard with `Keen::audits('showroom')`. |
| `src/Domains/Transfer/Events/*Chunk*ActionEvent.php`, `ProductPages*ActionEvent.php` (8 files) | Import Keen's `UnauditedActionEvent`. |
| `src/Mcp/ShowroomServer.php`, `src/Mcp/Tools/ListShowroomHistoryTool.php` | Delete the tool and its `TOOLS` entry (85 tools become 84). |
| `src/Domains/Catalog/Actions/ShowSettingsSummaryAction.php` | `routes.middleware` comes from `Package::routeMiddleware()`. |
| `config/showroom.php` | Reword the routes.middleware, audit and cortex banners. |
| `composer.json` | Constraints, suggest and branch alias. |
| `tests/TestCase.php`, `tests/KeenTestCase.php`, `tests/CortexTestCase.php` | Keen wiring per shape.md. |
| `tests/Cortex/CortexTest.php`, `tests/Keen/{HistoryTest,AuditHooksTest}.php`, `tests/Feature/{McpTest,ServiceProviderTest,PolicyTest,ComposerTest,SuiteConfigTest,DocsTest}.php`, `tests/Feature/Impex/{ImportExportTest,UpsertAttributeOptionsFlowTest,UpsertOwnersFlowTest}.php`, `tests/ArchTest.php` | Imports, moved history cases, tool counts, composer assertions and the source scan. |
| `openapi.json`, `client/`, `dist/atrium/` | Regenerated if the `/history` operation changes. `dist/atrium/build.json` hashes `../client/src`. |
| `README.md`, `docs/01-installation.md`, `docs/09-api.md`, `docs/10-mcp.md`, `docs/13-configuration.md`, `resources/boost/skills/showroom-development/SKILL.md`, `CLAUDE.md`, `AGENTS.md`, `CHANGELOG.md`, new `UPGRADE.md` | Documentation. |
