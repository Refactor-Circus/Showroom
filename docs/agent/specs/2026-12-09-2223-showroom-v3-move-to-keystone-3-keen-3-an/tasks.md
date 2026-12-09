# Tasks: Showroom v3: move to Keystone 3, Keen 3 and Cortex 3

Builds against the unreleased Keystone, Keen and Cortex v3 job worktrees and the Impex v3 job worktree, which does not exist yet. Do not start Group 1 until the Impex v3 worktree exists and builds on Keystone 3. Install only through the gitignored `composer.local.json` described in spec.md "Build setup": `COMPOSER=composer.local.json composer update`. Never run `composer local:install` or `local:update`, and never commit `composer.local.json`.

If a design question comes up, choose the most conservative option consistent with spec.md, record it in `decisions.md` and continue.

## Group 1: Build on Keystone 3, Keen 3 and Cortex 3
depends on: none
files: composer.local.json, composer.json, src/ShowroomServiceProvider.php, src/Domains/Asset/AssetServiceProvider.php, src/Domains/Association/AssociationServiceProvider.php, src/Domains/Attribute/AttributeServiceProvider.php, src/Domains/Category/CategoryServiceProvider.php, src/Domains/Channel/ChannelServiceProvider.php, src/Domains/Family/FamilyServiceProvider.php, src/Domains/Flag/FlagServiceProvider.php, src/Domains/Owner/OwnerServiceProvider.php, src/Domains/Workflow/WorkflowServiceProvider.php, src/Domains/Transfer/Events/AttributeOptionChunkUpsertingActionEvent.php, src/Domains/Transfer/Events/AttributeOptionChunkUpsertedActionEvent.php, src/Domains/Transfer/Events/OwnerChunkUpsertingActionEvent.php, src/Domains/Transfer/Events/OwnerChunkUpsertedActionEvent.php, src/Domains/Transfer/Events/ProductChunkUpsertingActionEvent.php, src/Domains/Transfer/Events/ProductChunkUpsertedActionEvent.php, src/Domains/Transfer/Events/ProductPagesExportingActionEvent.php, src/Domains/Transfer/Events/ProductPagesExportedActionEvent.php, src/Mcp/ShowroomServer.php, src/Mcp/Tools/ListShowroomHistoryTool.php, src/Domains/Catalog/Actions/ShowSettingsSummaryAction.php, config/showroom.php, tests/TestCase.php, tests/KeenTestCase.php, tests/CortexTestCase.php, tests/ArchTest.php, tests/Cortex/CortexTest.php, tests/Keen/HistoryTest.php, tests/Keen/AuditHooksTest.php, tests/Feature/McpTest.php, tests/Feature/ServiceProviderTest.php, tests/Feature/PolicyTest.php, tests/Feature/ComposerTest.php, tests/Feature/SuiteConfigTest.php, tests/Feature/Catalog/ShowSettingsSummaryActionTest.php, tests/Feature/Impex/ImportExportTest.php, tests/Feature/Impex/UpsertAttributeOptionsFlowTest.php, tests/Feature/Impex/UpsertOwnersFlowTest.php, docs/agent/standards-feedback.md
criteria: 1, 2, 3, 4, 5, 6, 7, 8, 9, 14

- [ ] 1.1 Write tests first:
  - `ComposerTest` for criterion 1, replacing "suggests Keen".
  - The `ArchTest` source scan for criterion 2, skipping itself.
  - Keen imports in `AuditHooksTest` and the three Impex flow tests (criteria 3, 4).
  - The `McpTest` tool count of 84 and no history tool. Replace its "declares its history tool" case with `Keen::audits('showroom')` being false in the base case (criteria 3, 7).
  - `tests/Keen/HistoryTest.php` for criteria 5 and 6. Move `PolicyTest`'s history case and `ServiceProviderTest`'s history case here, and delete them where they were. Do not import Keen's `ListHistoryTool`.
  - `CortexTest` ported to Cortex 3 for criteria 7 and 8.
  - A settings-summary test with a list and a single-string `routes.middleware` (criterion 9), in `tests/Feature/Catalog/ShowSettingsSummaryActionTest.php`.
- [ ] 1.2 Set up the build. Edit `composer.json` for criterion 1: constraints, `suggest`, and branch alias `3.0.x-dev`. Then write `composer.local.json` with path repositories to the Keystone, Keen, Cortex and Impex v3 worktrees, as in spec.md "Build setup", and run `COMPOSER=composer.local.json composer update --no-interaction`. Check that `vendor/refactor-circus/{keystone,keen,cortex,impex}` are symlinks to those worktrees.
- [ ] 1.3 Test cases:
  - The base `TestCase` binds Keen's `NullAuditTrail` and does not load Keen's provider.
  - `KeenTestCase` loads `KeenServiceProvider` and Keen's migrations through `ReflectionClass`, and keeps `KeenAuditTrail`.
  - `CortexTestCase` loads Keen's provider and migrations as well as Cortex's.
- [ ] 1.4 Provider and seams:
  - `ShowroomServiceProvider`: `definition()` without the history rule. `boot()` drops `registerCortex()` and `loadHistoryRoutes()` and adds a private `registerHistoryRule()` that calls `Keen::authorizeHistory('showroom', …)` with the 2.1 rule.
  - The 9 domain providers: Keen's `AuditHooks` and `Keen::audits('showroom')` guards.
  - The 8 Transfer events: Keen's `UnauditedActionEvent`.
  - Delete `ListShowroomHistoryTool` and its `TOOLS` entry in `ShowroomServer`.
- [ ] 1.5 `ShowSettingsSummaryAction` reports `routes.middleware` from `Package::routeMiddleware()`. Reword the `routes.middleware`, `audit` and `cortex` banners in `config/showroom.php` (criterion 9).
- [ ] 1.6 If Standards PR #4 is not merged in the installed `refactor-circus/standards`, add a `docs/agent/standards-feedback.md` row for Keen in `require` (architecture/dependencies).
- [ ] 1.7 Run `composer analyse`, `composer lint:check` and `composer test:types`, then `vendor/bin/pest`. All green.

## Group 2: API description, documentation and release notes
depends on: 1
files: openapi.json, client/src/schema.d.ts, client/dist/*, dist/atrium/*, README.md, docs/01-installation.md, docs/09-api.md, docs/10-mcp.md, docs/13-configuration.md, resources/boost/skills/showroom-development/SKILL.md, CLAUDE.md, AGENTS.md, CHANGELOG.md, UPGRADE.md, tests/Feature/DocsTest.php
criteria: 10, 11, 12, 13, 14

- [ ] 2.1 Write tests first: `DocsTest` cases for criteria 11 and 12, covering the absent names in README, `docs/*.md` (not `docs/agent/`), SKILL.md, CLAUDE.md and AGENTS.md; the Keen and Cortex statements; the CHANGELOG "To be released as v3.0.0" line; and the UPGRADE.md "Upgrading to 3.0 from 2.x" heading. Add a check that CLAUDE.md and AGENTS.md are identical, unless one exists already.
- [ ] 2.2 Run `composer client:generate` (criterion 10). If `client/src` changed, rebuild the Atrium module (`cd atrium && pnpm install && pnpm build`, or whatever `AtriumModuleTest` names) so that `dist/atrium/build.json`'s hash matches. If `GET /history` disappears from `openapi.json`, stop and record it in `decisions.md` (spec Risks).
- [ ] 2.3 Update README (the tools line, Cortex, History, the Keystone section), `docs/01-installation.md`, `docs/09-api.md`, `docs/10-mcp.md` (Cortex), `docs/13-configuration.md` (`audit.enabled`, `cortex.*`, `routes.middleware`), the Boost SKILL.md, and CLAUDE.md/AGENTS.md (criterion 13).
- [ ] 2.4 Fill CHANGELOG `[Unreleased]` with "To be released as v3.0.0", `### Breaking` and `### Changed`. Write `UPGRADE.md` "Upgrading to 3.0 from 2.x" as criterion 12 lists.
- [ ] 2.5 Run `composer test`, then `vendor/bin/pest`. All green.
