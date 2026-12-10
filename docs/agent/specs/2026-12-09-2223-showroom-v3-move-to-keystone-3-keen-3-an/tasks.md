# Tasks: Showroom v3: move to Keystone 3, Keen 3 and Cortex 3

This builds against the unreleased Keystone, Keen and Cortex v3 job worktrees and the Impex v3 job worktree (`/Users/jay/Projects/packages/Impex--2026-12-09-2222-impex-v3-move-to-keystone-3-keen-3-and-c`), which is not built yet. Do not start Group 1 until that worktree exists and builds on Keystone 3.

Install only through the gitignored `composer.local.json` described in spec.md "Build setup": `COMPOSER=composer.local.json composer update`. Never run `composer local:install` or `local:update`, and never commit `composer.local.json`.

Decisions D-001 to D-004 are in decisions.md. If a new design question comes up, choose the most conservative option consistent with spec.md, record it as the next D-entry and continue.

## Group 1: Build on Keystone 3, Keen 3 and Cortex 3
depends on: none
files: composer.local.json, composer.json, phpunit.xml.dist, src/ShowroomServiceProvider.php, src/Domains/Asset/AssetServiceProvider.php, src/Domains/Association/AssociationServiceProvider.php, src/Domains/Attribute/AttributeServiceProvider.php, src/Domains/Category/CategoryServiceProvider.php, src/Domains/Channel/ChannelServiceProvider.php, src/Domains/Family/FamilyServiceProvider.php, src/Domains/Flag/FlagServiceProvider.php, src/Domains/Owner/OwnerServiceProvider.php, src/Domains/Workflow/WorkflowServiceProvider.php, src/Domains/Transfer/Events/AttributeOptionChunkUpsertingActionEvent.php, src/Domains/Transfer/Events/AttributeOptionChunkUpsertedActionEvent.php, src/Domains/Transfer/Events/OwnerChunkUpsertingActionEvent.php, src/Domains/Transfer/Events/OwnerChunkUpsertedActionEvent.php, src/Domains/Transfer/Events/ProductChunkUpsertingActionEvent.php, src/Domains/Transfer/Events/ProductChunkUpsertedActionEvent.php, src/Domains/Transfer/Events/ProductPagesExportingActionEvent.php, src/Domains/Transfer/Events/ProductPagesExportedActionEvent.php, src/Mcp/ShowroomServer.php, src/Mcp/Tools/ListShowroomHistoryTool.php, src/Domains/Catalog/Actions/ShowSettingsSummaryAction.php, config/showroom.php, tests/Pest.php, tests/TestCase.php, tests/KeenTestCase.php, tests/CortexTestCase.php, tests/ArchTest.php, tests/Cortex/CortexTest.php, tests/Keen/HistoryTest.php, tests/Keen/AuditHooksTest.php, tests/Feature/Keen/HistoryTest.php, tests/Feature/Keen/AuditHooksTest.php, tests/Feature/McpTest.php, tests/Feature/ServiceProviderTest.php, tests/Feature/PolicyTest.php, tests/Feature/ComposerTest.php, tests/Feature/SuiteConfigTest.php, tests/Feature/Catalog/ShowSettingsSummaryActionTest.php, tests/Feature/PerformanceTest.php, tests/Feature/UpsertProductsPerformanceTest.php, tests/Feature/UpsertOwnersPerformanceTest.php, tests/Feature/UpsertAttributeOptionsPerformanceTest.php, tests/Feature/UpsertProductsActionTest.php, tests/Feature/UpsertOwnersActionTest.php, tests/Feature/UpsertAttributeOptionsActionTest.php, tests/Feature/Api/ProductPollingTest.php, tests/Feature/ExternalIdsTest.php, tests/Feature/FlagAssignmentTest.php, tests/Feature/OwnerWriterTest.php, tests/Feature/SlugBackfillTest.php, tests/Feature/Impex/ImportExportTest.php, tests/Feature/Impex/UpsertAttributeOptionsFlowTest.php, tests/Feature/Impex/UpsertOwnersFlowTest.php, docs/agent/standards-feedback.md
criteria: 2, 3, 4, 5, 6, 7, 8, 9

- [x] 1.1 Write tests first:
  - The `ArchTest` source scan for criterion 2, skipping itself.
  - Keen imports in `AuditHooksTest` and the three Impex flow tests (criteria 3, 4).
  - `McpTest`: 84 tools, with the history tool offered but not declared, and `Keen::audits('showroom')` true (criteria 3, 6, 7).
  - `PolicyTest`'s history case answering 200 after the grant, and `ServiceProviderTest`'s history case answering 200 (criteria 5, 6).
  - `tests/Feature/Keen/HistoryTest.php` for the subject, `decidesHistory`, middleware and audit-off cases (criteria 5, 6). Do not import Keen's `ListHistoryTool`.
  - `CortexTest` on Cortex 3 (criteria 7, 8).
  - The settings-summary list and single-string cases (criterion 9).
- [x] 1.2 Set up the build. Edit `composer.json`: Keystone, Keen and Impex `^3.0` in `require`; Cortex `^3.0` in `require-dev`; `suggest` only `laravel/scout`; branch alias `3.0.x-dev`. Criterion 1's test is written in Group 2. Write `composer.local.json` with path repositories to the Keystone, Keen, Cortex and Impex v3 worktrees, then run `COMPOSER=composer.local.json composer update --no-interaction`. Check that `vendor/refactor-circus/{keystone,keen,cortex,impex}` are symlinks to them.
- [x] 1.3 Test cases (D-002):
  - The base `TestCase` loads `KeenServiceProvider` and Keen's migrations (`ReflectionClass` path), with no `NullAuditTrail`.
  - Delete `KeenTestCase`, its `uses()` line and the `Keen` testsuite, and move `tests/Keen/*` to `tests/Feature/Keen/`.
  - `CortexTestCase` adds only Cortex.
  - `showroom.audit.enabled` false in `beforeEach` of the query-count and performance files listed in criterion 3.
- [x] 1.4 Provider and seams:
  - `ShowroomServiceProvider`: `definition()` without the history rule. `boot()` drops `registerCortex()` and `loadHistoryRoutes()` and adds `registerHistoryRule()` → `Keen::authorizeHistory('showroom', …)` (D-003).
  - The 9 domain providers: Keen's `AuditHooks` and `Keen::audits('showroom')` guards.
  - The 8 Transfer events: Keen's `UnauditedActionEvent`.
  - Delete `ListShowroomHistoryTool` and its `TOOLS` entry.
- [x] 1.5 `ShowSettingsSummaryAction` reports `Package::routeMiddleware()`. Reword the `routes.middleware`, `audit` and `cortex` banners (criterion 9).
- [x] 1.6 If Standards PR #4 is not in the installed standards, add a `docs/agent/standards-feedback.md` row for Keen and Impex in `require`.
- [x] 1.7 Run `composer analyse`, `composer lint:check` and `composer test:types`, then `vendor/bin/pest`. All green.

## Group 2: Require Impex, with a transfers switch
depends on: 1
files: src/Impex/ImpexIntegration.php, src/Domains/Transfer/TransferServiceProvider.php, src/Domains/Transfer/Actions/StartImportAction.php, src/Domains/Transfer/Actions/StartExportAction.php, src/Domains/Transfer/Exceptions/ImpexMissingException.php, src/Domains/Transfer/Exceptions/TransfersDisabledException.php, src/Mcp/ShowroomServer.php, config/showroom.php, lang/en/showroom.php, tests/ArchTest.php, tests/Feature/ComposerTest.php, tests/Feature/SuiteConfigTest.php, tests/Feature/Impex/ImportExportTest.php, tests/Feature/Impex/TransfersSwitchTest.php, atrium/types/impex-schema.d.ts
criteria: 1, 15, 16

- [ ] 2.1 Write tests first:
  - `ComposerTest` for criterion 1, replacing "suggests Keen".
  - `tests/Feature/Impex/TransfersSwitchTest.php` for criterion 15: on by default; off through `defineEnvironment()` (no route, no tools, no `showroom:*` flows, `StartExportAction` throws `TransfersDisabledException` with 501); a legacy `impex.enabled` false is off too. Delete `ImportExportTest`'s "says so when Impex is switched off".
  - Extend the `ArchTest` scan with `ImpexMissingException` and `class_exists(ImpexServiceProvider`, and reword the comment on the layering rule.
  - `SuiteConfigTest`: `transfers.enabled` true by default.
- [ ] 2.2 `ImpexIntegration::enabled()` replaces `active()`; drop the `class_exists`/`getProvider` checks and `webhooks()`'s `class_exists(StreamRegistry::class)`. Switch `TransferServiceProvider`, `ShowroomServer::createContext()`, `StartImportAction` and `StartExportAction` to `enabled()`.
- [ ] 2.3 Add `TransfersDisabledException` (501), delete `ImpexMissingException`, and replace `impex_missing` with `transfers_disabled` in `lang/en/showroom.php`.
- [ ] 2.4 `config/showroom.php`: add the `transfers` section and its banner (`SHOWROOM_TRANSFERS_ENABLED`). Remove `impex.enabled`, and reword the `impex` banner to say Impex is a dependency and point to `transfers.enabled`.
- [ ] 2.5 Compare `atrium/types/impex-schema.d.ts` with the Impex v3 worktree's `client/src/schema.d.ts` and copy it if it differs. Run the Atrium module typecheck (criterion 16).
- [ ] 2.6 Run `composer analyse` and `composer lint:check`, then `vendor/bin/pest`. All green.

## Group 3: API description, documentation and release notes
depends on: 2
files: openapi.json, client/src/schema.d.ts, client/dist/*, dist/atrium/*, README.md, docs/01-installation.md, docs/09-api.md, docs/10-mcp.md, docs/12-impex.md, docs/13-configuration.md, resources/boost/skills/showroom-development/SKILL.md, CLAUDE.md, AGENTS.md, CHANGELOG.md, UPGRADE.md, tests/Feature/DocsTest.php
criteria: 10, 11, 12, 13, 14

- [ ] 3.1 Write tests first: `DocsTest` cases for criteria 11 and 12 (absent names, the Keen, Cortex, Impex and `transfers.enabled` statements, the CHANGELOG line, the UPGRADE heading), and a check that CLAUDE.md and AGENTS.md are identical, unless one exists already.
- [ ] 3.2 Run `composer client:generate` (criterion 10). If `client/src` changed, rebuild the Atrium module so that `dist/atrium/build.json`'s hash matches. If `GET /history` disappears from `openapi.json`, stop and record a decision.
- [ ] 3.3 Update README, `docs/01-installation.md`, `docs/09-api.md`, `docs/10-mcp.md`, `docs/12-impex.md`, `docs/13-configuration.md`, the Boost SKILL.md and CLAUDE.md/AGENTS.md (criteria 11, 13).
- [ ] 3.4 Fill CHANGELOG `[Unreleased]` with "To be released as v3.0.0", `### Breaking` and `### Changed`, including Impex required, `transfers.enabled` replacing `impex.enabled`, and `TransfersDisabledException`. Write `UPGRADE.md` as criterion 12 lists.
- [ ] 3.5 Run `composer test`, then `vendor/bin/pest`. All green.
