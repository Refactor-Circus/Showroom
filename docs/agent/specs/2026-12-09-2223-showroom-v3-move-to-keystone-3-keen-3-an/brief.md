Risk: high

## What changed
- Composer: `keystone`, `keen` and `impex` are now `^3.0` in `require`. `cortex` `^3.0` is in `require-dev`. `suggest` has only `laravel/scout`. The branch alias is `3.0.x-dev`.
- Keen: the history route and the `list-showroom-history-tool` are now served by Keen. `ListShowroomHistoryTool` is deleted and `ShowroomServer::TOOLS` is down to 84 entries. `ShowroomServiceProvider::boot()` registers the history rule with `Keen::authorizeHistory()`. The 9 domain providers register their audit labels on Keen's `AuditHooks`, guarded by `Keen::audits('showroom')`. The 8 Transfer chunk and page events implement Keen's `UnauditedActionEvent`.
- Impex: Impex is now required. `ImpexIntegration::active()` becomes `enabled()`, which reads `showroom.transfers.enabled` and still honours a published `impex.enabled` false. `TransfersDisabledException` (501) replaces `ImpexMissingException`. `config/showroom.php` gets a `transfers` section and drops `impex.enabled`.
- Config and settings summary: `routes.middleware` is reported through `Package::routeMiddleware()`, and the config banners are updated.
- API description and client: `openapi.json`, `client/`, `dist/atrium/build.json` and `atrium/types/impex-schema.d.ts` are regenerated.
- Docs: README, `docs/`, the Boost skill, `CLAUDE.md`, `AGENTS.md`, CHANGELOG and a new `UPGRADE.md` are updated.
- Tests: the base `TestCase` loads Keen and its migrations. `KeenTestCase` and the `Keen` testsuite are removed, and `tests/Keen` moves to `tests/Feature/Keen`. Files that count queries or time runs set `showroom.audit.enabled` false.

## Why
Showroom v3.0.0 builds on Keystone 3, Keen 3, Impex 3 and Cortex 3. Keystone 3 removed its audit, history and Cortex helpers. Keen now owns audit and history, and Cortex finds packages itself. The public API (routes, MCP tool names, config keys) stays the same.

Decisions that shaped it:
- D-001: Impex is required, with `showroom.transfers.enabled` as the switch.
- D-002: the tests load Keen in the base `TestCase` with no `NullAuditTrail`.
- D-003: Showroom keeps its own `showroom.history.view` permission.
- D-004 and D-005: `transfers.enabled` replaces `impex.enabled`, and the old key is still honoured.
- D-006: tests identify a package's routes by controller namespace, not by route-name prefix, because Keen's route shares the prefix.
- D-007: fixed counts of `TOOLS` were dropped or updated.
- D-008: Cortex namespaces pulled tools as `showroom__{tool}`.
- D-009: sibling packages are installed as copies, not symlinks, when regenerating `openapi.json`.

## Look at
- `src/ShowroomServiceProvider.php:57`: `boot()` and the history rule (`registerHistoryRule`, `allowsHistory`). The rule must match 2.x exactly, and it is now registered lazily with Keen.
- `src/Impex/ImpexIntegration.php:60`: `enabled()` is the single transfers switch, including the legacy `impex.enabled` fallback. Check that routes, tools, flows and webhooks all follow it.
- `config/showroom.php`: the new `transfers` section, the removed `impex.enabled`, and the changed banners. Config keys are a public contract.
- `composer.json`: Impex and Keen moved into `require`. `architecture/dependencies` as installed still says an optional integration is never in `require`, and a `docs/agent/standards-feedback.md` row records this.
- `tests/Feature/Keen/HistoryTest.php` and `tests/Feature/Impex/TransfersSwitchTest.php`: the 403 and 404 behaviour and the on and off switch.

## Tested
Round 3 gate: PASS. PHPStan has 0 errors, Pint passes, type coverage is 100%, and Pest passes (1154 tests, 7747 assertions).
- 1: `tests/Feature/ComposerTest.php`.
- 2: the source scan in `tests/ArchTest.php`.
- 3 and 4: `tests/Feature/Keen/AuditHooksTest.php`, `McpTest`, and the Impex flow tests.
- 5 and 6: `PolicyTest`, `tests/Feature/Keen/HistoryTest.php`, `ServiceProviderTest` and `McpTest`.
- 7 and 8: `McpTest` and `tests/Cortex/CortexTest.php`.
- 9: `ShowSettingsSummaryActionTest` and `SuiteConfigTest`.
- 10: `tests/OpenApi/OpenApiTest.php` and `AtriumModuleTest`.
- 11 to 13: `tests/Feature/DocsTest.php`.
- 15 and 16: `tests/Feature/Impex/TransfersSwitchTest.php`, `ArchTest` and `AtriumModuleTest`.

## Risks
- Breaking for hosts: Keen and Impex are always installed now, so hosts start recording audits and need Keen's and Impex's migrations. `showroom.audit.enabled` false is the opt-out. Hosts that exclude these providers from discovery are unsupported.
- `GET /showroom/history` now answers 403 where 2.x answered 404 without a trail, and it needs `showroom.history.view`.
- Merge order: the PR must not merge before Keystone, Keen, Cortex and Impex v3.0.0 are tagged. Until then `main` would stop installing for other packages' jobs. The job builds through a gitignored `composer.local.json` with path repositories.
- `openapi.json` was regenerated, so the history operation text may differ because it now comes from Keen's controller.
- Open findings: none (nits: 0).
