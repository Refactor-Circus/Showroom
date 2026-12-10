# Showroom v3: move to Keystone 3, Keen 3 and Cortex 3

Ticket: [#22](https://github.com/Refactor-Circus/Showroom/issues/22). Release: v3.0.0. Blocked by Keystone #21, Keen #15, Cortex #24 and Impex v3 (`Impex--2026-12-09-2222-impex-v3-move-to-keystone-3-keen-3-and-c`, not yet built). Decisions: decisions.md, D-001 to D-004 (see the Addendum).

## Goal

Showroom builds on Keystone 3.0, Keen 3.0, Impex 3.0 and Cortex 3.0 and ships as v3.0.0. Keen and Impex are hard dependencies. Keen serves Showroom's history and owns its audit seams, `showroom.transfers.enabled` switches Impex transfers off, and Cortex picks Showroom up by itself. The public API (routes, MCP tool names other than the history tool's declaration, config keys) is unchanged.

## Acceptance criteria

### Composer

1. `composer.json`: `require` has `refactor-circus/keystone`, `refactor-circus/keen` and `refactor-circus/impex`, each `^3.0` (D-001). `require-dev` has `refactor-circus/cortex` `^3.0`, and neither Keen nor Impex. `suggest` has only `laravel/scout`. `extra.branch-alias.dev-main` is `3.0.x-dev`. `tests/Feature/ComposerTest.php` asserts each of these, replacing the "suggests Keen" case.

### Removed Keystone APIs

2. A source scan in `tests/ArchTest.php` (which skips itself) finds none of these strings in `src/`, `config/`, `database/`, `workbench/` or `tests/`: `Keystone\Audit\`, `Keystone\Contracts\UnauditedActionEvent`, `Keystone\Cortex\`, `ListHistoryTool`, `ListShowroomHistoryTool`, `registerCortex`, `loadHistoryRoutes`, `withoutHistory`, `ImpexMissingException`, `class_exists(ImpexServiceProvider`. `src/Mcp/Tools/ListShowroomHistoryTool.php` no longer exists. Calls to the removed `Package::audits()` or `Package::authorizeHistory()` are caught by PHPStan (criterion 14), not by the scan.

### Audit seams

3. All 9 domain service providers that name their records register those labels on `RefactorCircus\Keen\Audit\AuditHooks`, inside their existing `booted()` callback and only while `Keen::audits('showroom')` is true, as in 2.x (the guard is checked by review and PHPStan; the positive path by the test below). `tests/Keen/AuditHooksTest.php` passes with only its import changed. The base `TestCase` loads Keen's provider and migrations, and binds no `NullAuditTrail` (D-002). `Keen::audits('showroom')` is true there: `McpTest`'s `audits()` false assertion becomes true. These files set `showroom.audit.enabled` false, because their query counts or timings must not include audit writes: `PerformanceTest`, `Upsert{Products,Owners,AttributeOptions}PerformanceTest`, `Upsert{Products,Owners,AttributeOptions}ActionTest`, `ProductPollingTest`, `ExternalIdsTest`, `FlagAssignmentTest`, `OwnerWriterTest` and `SlugBackfillTest`. Their existing limits are unchanged.
4. The 8 Transfer events that were unaudited (`{AttributeOption,Owner,Product}Chunk{Upserting,Upserted}ActionEvent`, `ProductPages{Exporting,Exported}ActionEvent`) implement `RefactorCircus\Keen\Contracts\UnauditedActionEvent`. `ImportExportTest`, `UpsertAttributeOptionsFlowTest` and `UpsertOwnersFlowTest` assert this with Keen's interface.

### History (served by Keen)

5. `ShowroomServiceProvider::boot()` registers the history rule with `Keen::authorizeHistory('showroom', …)`, and `definition()` holds no history rule. The rule is unchanged: it requires `showroom.history.view`, and `view` on a model subject or `viewAny` on a class subject. Every package has its own history permission (D-003). With authorization on:
   - in `PolicyTest`, a user with only `showroom.products.view` gets 403 on `GET /showroom/history`, and 200 once granted `showroom.history.view` (it was 404 in 2.x, without a trail);
   - in `tests/Feature/Keen/HistoryTest.php`, a user with `showroom.history.view` but not `showroom.products.view` gets 403 on `GET /showroom/history?subject_type=showroom_product&subject_id=<id>`;
   - in the same file, `Keen::decidesHistory('showroom')` is true.
6. In the main suite (history tests stay there; `KeenTestCase` and the `Keen` testsuite in `phpunit.xml.dist` are removed, and `tests/Keen/*` moves to `tests/Feature/Keen/`), Keen serves Showroom's history in place of Showroom:
   - `route('showroom.history.index')` ends with `/showroom/history`, and that route's `gatherMiddleware()` equals `Package::routeMiddleware()` of `showroom`;
   - `list-showroom-history-tool` is reachable on `ShowroomServer` through tool search and answers `{data, next_cursor}`;
   - with `showroom.audit.enabled` false the route answers 404 and the tool is not offered.

   `ServiceProviderTest`'s "serves its audit history" case asserts the route and a 200. `McpTest`'s "declares its history tool" case asserts that the tool is offered and not declared in `TOOLS`.
7. `ShowroomServer::TOOLS` has 84 entries and none is named `list-showroom-history-tool`. Asserted in `McpTest` and `CortexTest`.

### Cortex

8. `CortexTestCase` extends the base `TestCase`, which now loads Keen, and adds Cortex. `tests/Cortex/CortexTest.php` keeps its cases on Cortex 3:
   - `McpServerRegistry` has `showroom` → `ShowroomServer` with Showroom's default instructions;
   - `ToolRegistry` has the name of every entry in `ShowroomServer::TOOLS`, tagged `showroom`, plus `list-showroom-history-tool` while Showroom audits;
   - `showroom.cortex.tools` limits the tools;
   - published instructions and descriptions are served;
   - with `showroom.cortex.enabled` false, `app(\RefactorCircus\Cortex\Cortex::class)->packages()->for($package)->active()` (or its facade) is false and its `instructions()` and `description()` are null.

### Config and settings summary

9. `ShowSettingsSummaryAction` (and `GET /showroom/settings-summary`) reports `routes.middleware` as `Package::routeMiddleware()`: a list of strings is reported as configured, and a single string such as `'api'` is reported as `['api', 'auth:api']`. One test covers both cases. In `config/showroom.php`:
   - the `routes.middleware` banner says the value must be a list of strings and that any other value falls back to `['api', 'auth:api']`;
   - the `audit` banner says Keen serves the history route and tool;
   - the `cortex` banner says Cortex offers the server and tools itself.

   The `audit` and `cortex` sections and their defaults are unchanged, and `SuiteConfigTest` passes against Keystone 3's `ConfigShape`.

### API description

10. `openapi.json` and `client/` are regenerated with `composer client:generate`. `GET /history` (`showroom.history.index`) is still documented, and `tests/OpenApi/OpenApiTest.php` passes. If `client/src` changed, `dist/atrium/` is rebuilt and `AtriumModuleTest` passes.

### Documentation and release

11. README, `docs/*.md` (not `docs/agent/`), `resources/boost/skills/showroom-development/SKILL.md`, `CLAUDE.md` and `AGENTS.md` contain none of: `registerCortex`, `loadHistoryRoutes`, `ListShowroomHistoryTool`, `Package::audits()`, `CortexIntegration`, `Keystone\Audit`, `Keystone\Contracts\UnauditedActionEvent`. They state that:
    - Keen is a dependency, records Showroom's changes, and serves `GET /showroom/history` and `list-showroom-history-tool`;
    - `showroom.audit.enabled` false keeps Showroom out of the audit log;
    - Cortex, when installed, offers Showroom's server and tools itself, and `showroom.cortex.*` still applies;
    - `routes.middleware` is a list of strings;
    - Impex is a dependency, and `showroom.transfers.enabled` switches imports, exports, feeds and webhooks off (`docs/12-impex.md`, `docs/13-configuration.md`, README). No doc says "when Impex is installed" or `composer require refactor-circus/impex`.

    `tests/Feature/DocsTest.php` asserts the absences and the Keen and Cortex statements.
12. CHANGELOG `[Unreleased]` says "To be released as v3.0.0" and has `### Breaking` and `### Changed` entries for the changes above, linking `UPGRADE.md`. A new `UPGRADE.md` has "Upgrading to 3.0 from 2.x" for host applications:
    - require Showroom 3, which brings Keystone 3, Keen 3 and Impex 3, plus Cortex 3 if used;
    - run Keen's and Impex's migrations, since both are always installed now; set `showroom.audit.enabled` false to keep Showroom out of the log, and `showroom.transfers.enabled` false to switch transfers off. A published `impex.enabled` false still works; move it to `transfers.enabled`;
    - the history route and tool keep their path, name, middleware and rule, now served by Keen; re-run `route:cache`;
    - Cortex offers Showroom without registration;
    - `routes.middleware` must be a list of strings.

    `DocsTest` asserts the CHANGELOG line and the UPGRADE heading.
13. `CLAUDE.md` and `AGENTS.md` describe the v3 wiring (no `registerCortex()`, `loadHistoryRoutes()` or `CortexIntegration::for()`; `Keen::authorizeHistory()` in `boot()`; `Keen::audits('showroom')` guards). The two files stay identical.

### Impex required (D-001, D-004)

15. `ImpexIntegration` has no `active()` and no `class_exists()` or `getProvider()` check; `webhooks()` drops its `class_exists(StreamRegistry::class)`. Transfers are on while `showroom.transfers.enabled` is on: `$package->flag('transfers.enabled', true)`, and a published `impex.enabled` set to false also turns them off (D-004). `config/showroom.php` has `'transfers' => ['enabled' => filter_var(env('SHOWROOM_TRANSFERS_ENABLED', true), FILTER_VALIDATE_BOOLEAN)]` with its own banner, and drops `impex.enabled`. While on, Showroom serves:
    - the Transfer routes;
    - `StartImportTool` and `StartExportTool`;
    - the flows;
    - webhooks, if `impex.webhooks.enabled`.

    While off, none of them: `POST /showroom/imports` answers 404, the tools are not offered, `FlowRegistry` has no `showroom:*` flow, and `StartExportAction` throws `TransfersDisabledException` (501, `showroom::showroom.transfers_disabled`). `ImpexMissingException` and the `impex_missing` string are gone. Tested in `tests/Feature/Impex/TransfersSwitchTest.php`, with the flag set in `defineEnvironment()` for the off case, so routes and flows are read at boot. That file replaces `ImportExportTest`'s "says so when Impex is switched off". The `ArchTest` rule "code outside src/Impex uses no Impex class" stays, as layering, with its comment reworded.
16. `atrium/types/impex-schema.d.ts` equals Impex v3's `client/src/schema.d.ts` (copied if it changed), and the Atrium module's typecheck and `AtriumModuleTest` pass.

### Gate

14. `composer test` passes: PHPStan, Pint, 100% type coverage and Pest, the Cortex, RenamedTables and OpenApi suites included.

## Design

### Provider (`ShowroomServiceProvider`)

- `definition()`: `Package::make('showroom', 'RefactorCircus\\Showroom')->label('Showroom')->server(ShowroomServer::class)->authorization()`.
- `boot()`: drop `registerCortex()` and `loadHistoryRoutes()` and their comments. Add `$this->registerHistoryRule()`, a private method that calls `Keen::authorizeHistory('showroom', fn (?Authenticatable $user, Model|string|null $subject): bool => …)` with the 2.1 closure body. The closure resolves the package lazily as `$this->package()`, or through `Authorizer::for()` on it inside the closure. Use the `RefactorCircus\Keen\Facades\Keen` facade, or `app(Keen::class)`, whichever Keen's README shows.
- Domain providers: `use RefactorCircus\Keen\Audit\AuditHooks;` and `if (! Keen::audits('showroom')) { return; }` inside the existing `booted()` callback. Comments name Keen instead of `Package::audits()`.
- `ShowroomServer`: drop `ListShowroomHistoryTool` from `TOOLS`. Keen adds the tool inside the `ToolSearch` group through `McpHooks`.

### Tests

- `tests/TestCase.php` adds `KeenServiceProvider` to its providers (Impex is already there) and loads Keen's migrations through `dirname((new ReflectionClass(KeenServiceProvider::class))->getFileName(), 2).'/database/migrations'`, as Cortex's TestCase does. It does not use a hard-coded `vendor/` path, because Keen is a path-repository symlink while building. No `NullAuditTrail` binding (D-002). Delete `KeenTestCase`, its `uses()` line in `tests/Pest.php` and the `Keen` testsuite. Move `tests/Keen/*` to `tests/Feature/Keen/`. `CortexTestCase` drops its own Keen wiring, if any.
- The query-count and performance files listed in criterion 3 set `showroom.audit.enabled` false in `beforeEach` (Keen reads it per event).
- Call Keen's tool by name through `ShowroomServer`'s tool search, or with Keystone 3's `McpTools::call()` given a tool instance. Do not import Keen's internal `ListHistoryTool` class name, which the criterion 2 scan forbids by name.

### Transfers switch (D-001, D-004)

- Replace `ImpexIntegration::active()` with `ImpexIntegration::enabled(): bool`, which returns `$package->flag('transfers.enabled', true) && $config->get('showroom.impex.enabled') !== false`. `TransferServiceProvider`, `ShowroomServer::createContext()` (the `TRANSFER_TOOLS` filter stays, keyed on `enabled()`), `StartImportAction` and `StartExportAction` ask it.
- `Domains\Transfer\Exceptions\TransfersDisabledException` (final, extends `ShowroomException`, status 501) replaces `ImpexMissingException`, and `lang/en/showroom.php` replaces `impex_missing` with `transfers_disabled`.
- `config/showroom.php`: a `transfers` section with a banner, placed before the `impex` section (keep `ConfigShape`'s shared sections first). `impex.enabled` is removed; the `impex` banner points to `transfers.enabled`.

### Build setup

The suite v3 packages are unreleased. Install only through a gitignored `composer.local.json` (`.gitignore` already lists `composer.local.json` and `composer.local.lock`): a copy of `composer.json` with `"minimum-stability": "dev"` and `"prefer-stable": true`. Ahead of every VCS entry in its `repositories`, it lists one `path` repository each (`"options": {"symlink": true, "versions": {"refactor-circus/<pkg>": "3.0.x-dev"}}`) for:

- `/Users/jay/Projects/packages/Keystone--2026-12-09-1718-keystone-v3-keep-only-generic-helpers`
- `/Users/jay/Projects/packages/Keen--2026-12-09-1728-keen-v3-own-audit-and-serve-every-packag`
- `/Users/jay/Projects/packages/Cortex--2026-12-09-1729-cortex-v3-pull-suite-packages-audit-thro`
- `/Users/jay/Projects/packages/Impex--2026-12-09-2222-impex-v3-move-to-keystone-3-keen-3-and-c` (not built yet; Group 1 waits for it)

Install with `COMPOSER=composer.local.json composer update`. Never run `composer local:install` or `local:update` (they rebuild the file against the sibling main checkouts).

### Standards

See standards.md. `architecture/dependencies` as installed (dev-main before Standards PR #4) still says "an optional integration is never in `require`". Keen and Impex in `require` follow the suite direction that Standards PR #4 writes down; add a `docs/agent/standards-feedback.md` row if PR #4 is not merged when this builds.

## Out of scope

- Impex's own v3 migration. Changes to Showroom's Impex flows beyond what Impex 3's API forces.
- Moving Cortex into `require` (Cortex UPGRADE: `require-dev` only).
- Atrium module source changes (`atrium/src`); only a rebuild if `client/src` changes.
- Any data migration: Keen stores package keys and morph names, not moved class names.

## Risks and open questions

- **Blocked on Impex v3.** `require-dev` needs `refactor-circus/impex` `^3.0`, and the Impex tests need Impex built on Keystone 3. The build waits for the Impex v3 job worktree. The Showroom PR must not merge before Keystone, Keen, Cortex and Impex v3.0.0 are tagged, or `main` stops installing for other packages' jobs.
- **Keen's and Impex's providers must be loaded.** Both are required and discovered. A host that excludes them from discovery is unsupported; UPGRADE.md says so.
- **Audit writes in the Feature suite.** With Keen loaded everywhere (D-002), Feature tests now write audit entries. Only the files in criterion 3 switch it off. If another file turns flaky or slow, switch it off there too, and record that in decisions.md.
- **The OpenAPI history operation now comes from Keen's controller.** Scramble may describe its 404 or other responses differently, for example "No audit log is available." in place of "…installed…". Commit what the export produces. If the operation disappears from `openapi.json`, stop and record it as a decision; it is part of the documented API.
- **Hosts start recording.** In 2.x Keen was optional; in 3.0 every host has it. UPGRADE.md must say so, with the opt-out.
- Answered: Impex moves into `require` (D-001).

## Addendum 2026-12-09: user decisions (D-001 to D-004)

- D-001: Impex is required (`^3.0` in `require`; out of `require-dev` and `suggest`). The optional-Impex guard and mode go. `showroom.transfers.enabled` (on by default, `Package::flag()`) is the suite-style switch. The Atrium Impex types are refreshed. New criteria 15 and 16; criteria 1, 2, 11 and 12 extended.
- D-002: the base `TestCase` loads Keen; no `NullAuditTrail` binding. Query-count and performance files set `showroom.audit.enabled` false. History tests stay in the main suite, and `KeenTestCase` and the `Keen` suite are removed. Criteria 3, 5, 6 and 8 and the Tests design updated.
- D-003: Showroom keeps its own `showroom.history.view`, registered through `Keen::authorizeHistory()`. Criterion 5 unchanged in substance.
- D-004 (my follow-up to D-001; the user can overrule it before approving): `transfers.enabled` replaces `impex.enabled`, and a legacy published `impex.enabled` false is still honoured. `TransfersDisabledException` (501) replaces `ImpexMissingException`.
