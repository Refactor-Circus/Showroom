# Showroom v3: move to Keystone 3, Keen 3 and Cortex 3

Ticket: [#22](https://github.com/Refactor-Circus/Showroom/issues/22). Release: v3.0.0. Blocked by Keystone #21, Keen #15, Cortex #24 and Impex v3 (not yet built).

## Goal

Showroom builds on Keystone 3.0, Keen 3.0 and Cortex 3.0 and ships as v3.0.0. Keen now serves Showroom's history and owns its audit seams, and Cortex picks Showroom up by itself. The public API (routes, MCP tool names other than the history tool's declaration, config keys) is unchanged.

## Acceptance criteria

### Composer

1. `composer.json`: `require` has `refactor-circus/keystone` `^3.0` and `refactor-circus/keen` `^3.0`. `require-dev` has `refactor-circus/cortex` `^3.0` and `refactor-circus/impex` `^3.0`, and not `refactor-circus/keen`. `suggest` has neither `refactor-circus/keen` nor `refactor-circus/cortex`, and keeps `refactor-circus/impex` and `laravel/scout`. `extra.branch-alias.dev-main` is `3.0.x-dev`. `tests/Feature/ComposerTest.php` asserts each of these, replacing the "suggests Keen" case.

### Removed Keystone APIs

2. A source scan in `tests/ArchTest.php` (which skips itself) finds none of these strings in `src/`, `config/`, `database/`, `workbench/` or `tests/`: `Keystone\Audit\`, `Keystone\Contracts\UnauditedActionEvent`, `Keystone\Cortex\`, `ListHistoryTool`, `ListShowroomHistoryTool`, `registerCortex`, `loadHistoryRoutes`, `withoutHistory`. `src/Mcp/Tools/ListShowroomHistoryTool.php` no longer exists. Calls to the removed `Package::audits()` or `Package::authorizeHistory()` are caught by PHPStan (criterion 14), not by the scan.

### Audit seams

3. All 9 domain service providers that name their records register those labels on `RefactorCircus\Keen\Audit\AuditHooks`, inside their existing `booted()` callback and only while `Keen::audits('showroom')` is true, as in 2.x (the guard is checked by review and PHPStan; the positive path by the test below). `tests/Keen/AuditHooksTest.php` passes with only its import changed. In the base `TestCase` (no Keen provider, `NullAuditTrail` bound), `Keen::audits('showroom')` is false: this assertion replaces the one in `McpTest` that asserted `audits()` false.
4. The 8 Transfer events that were unaudited (`{AttributeOption,Owner,Product}Chunk{Upserting,Upserted}ActionEvent`, `ProductPages{Exporting,Exported}ActionEvent`) implement `RefactorCircus\Keen\Contracts\UnauditedActionEvent`. `ImportExportTest`, `UpsertAttributeOptionsFlowTest` and `UpsertOwnersFlowTest` assert this with Keen's interface.

### History (served by Keen)

5. `ShowroomServiceProvider::boot()` registers the history rule with `Keen::authorizeHistory('showroom', …)`, and `definition()` holds no history rule. The rule is unchanged: it requires `showroom.history.view`, and `view` on a model subject or `viewAny` on a class subject. In the Keen suite (`tests/Keen/HistoryTest.php`), with authorization on:
   - a user with only `showroom.products.view` gets 403 on `GET /showroom/history`, and 200 once granted `showroom.history.view` (this case moves here from `PolicyTest`);
   - a user with `showroom.history.view` but not `showroom.products.view` gets 403 on `GET /showroom/history?subject_type=showroom_product&subject_id=<id>`;
   - `Keen::decidesHistory('showroom')` is true.
6. In the Keen suite, Keen serves Showroom's history in place of Showroom:
   - `route('showroom.history.index')` ends with `/showroom/history`, and that route's `gatherMiddleware()` equals `Package::routeMiddleware()` of `showroom`;
   - `list-showroom-history-tool` is reachable on `ShowroomServer` through tool search and answers `{data, next_cursor}`;
   - with `showroom.audit.enabled` false the route answers 404 and the tool is not offered.

   These cases replace `tests/Keen/HistoryTest.php`'s current cases, `ServiceProviderTest`'s "serves its audit history" case and `McpTest`'s "declares its history tool" case.
7. `ShowroomServer::TOOLS` has 84 entries and none is named `list-showroom-history-tool`. Asserted in `McpTest` and `CortexTest`.

### Cortex

8. `CortexTestCase` loads Keen's provider and migrations as well as Cortex's. `tests/Cortex/CortexTest.php` keeps its cases on Cortex 3:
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
    - `routes.middleware` is a list of strings.

    `tests/Feature/DocsTest.php` asserts the absences and the Keen and Cortex statements.
12. CHANGELOG `[Unreleased]` says "To be released as v3.0.0" and has `### Breaking` and `### Changed` entries for the changes above, linking `UPGRADE.md`. A new `UPGRADE.md` has "Upgrading to 3.0 from 2.x" for host applications:
    - require Showroom 3 with Keystone 3 and Keen 3, and Cortex 3 and Impex 3 if used;
    - run Keen's migrations, since Keen is always installed now; set `showroom.audit.enabled` false to keep Showroom out of the log;
    - the history route and tool keep their path, name, middleware and rule, now served by Keen; re-run `route:cache`;
    - Cortex offers Showroom without registration;
    - `routes.middleware` must be a list of strings.

    `DocsTest` asserts the CHANGELOG line and the UPGRADE heading.
13. `CLAUDE.md` and `AGENTS.md` describe the v3 wiring (no `registerCortex()`, `loadHistoryRoutes()` or `CortexIntegration::for()`; `Keen::authorizeHistory()` in `boot()`; `Keen::audits('showroom')` guards). The two files stay identical.

### Gate

14. `composer test` passes: PHPStan, Pint, 100% type coverage and Pest, Cortex and Keen suites included.

## Design

### Provider (`ShowroomServiceProvider`)

- `definition()`: `Package::make('showroom', 'RefactorCircus\\Showroom')->label('Showroom')->server(ShowroomServer::class)->authorization()`.
- `boot()`: drop `registerCortex()` and `loadHistoryRoutes()` and their comments. Add `$this->registerHistoryRule()`, a private method that calls `Keen::authorizeHistory('showroom', fn (?Authenticatable $user, Model|string|null $subject): bool => …)` with the 2.1 closure body. The closure resolves the package lazily as `$this->package()`, or through `Authorizer::for()` on it inside the closure. Use the `RefactorCircus\Keen\Facades\Keen` facade, or `app(Keen::class)`, whichever Keen's README shows.
- Domain providers: `use RefactorCircus\Keen\Audit\AuditHooks;` and `if (! Keen::audits('showroom')) { return; }` inside the existing `booted()` callback. Comments name Keen instead of `Package::audits()`.
- `ShowroomServer`: drop `ListShowroomHistoryTool` from `TOOLS`. Keen adds the tool inside the `ToolSearch` group through `McpHooks`.

### Tests

- `tests/TestCase.php` binds `RefactorCircus\Keen\Audit\Contracts\AuditTrail` to `RefactorCircus\Keen\Audit\NullAuditTrail` in a hook that `KeenTestCase` (and `CortexTestCase`) skip or override, so Keen's `KeenAuditTrail` binding stands there. Keen's provider is not loaded in the base case, so the performance and query-count tests record nothing.
- `KeenTestCase` and `CortexTestCase` load Keen's migrations through `dirname((new ReflectionClass(KeenServiceProvider::class))->getFileName(), 2).'/database/migrations'`, as Cortex's TestCase does, not a hard-coded `vendor/` path, because Keen is a path-repository symlink while building.
- History cases that need the route or the tool move into `tests/Keen/`.
- Call Keen's tool by name through `ShowroomServer`'s tool search, or with Keystone 3's `McpTools::call()` given a tool instance. Do not import Keen's internal `ListHistoryTool` class name, which the criterion 2 scan forbids by name.

### Build setup

The suite v3 packages are unreleased. Install only through a gitignored `composer.local.json` (`.gitignore` already lists `composer.local.json` and `composer.local.lock`): a copy of `composer.json` with `"minimum-stability": "dev"` and `"prefer-stable": true`. Ahead of every VCS entry in its `repositories`, it lists one `path` repository each (`"options": {"symlink": true, "versions": {"refactor-circus/<pkg>": "3.0.x-dev"}}`) for:

- `/Users/jay/Projects/packages/Keystone--2026-12-09-1718-keystone-v3-keep-only-generic-helpers`
- `/Users/jay/Projects/packages/Keen--2026-12-09-1728-keen-v3-own-audit-and-serve-every-packag`
- `/Users/jay/Projects/packages/Cortex--2026-12-09-1729-cortex-v3-pull-suite-packages-audit-thro`
- the Impex v3 job worktree, once it exists

Install with `COMPOSER=composer.local.json composer update`. Never run `composer local:install` or `local:update` (they rebuild the file against the sibling main checkouts).

### Standards

See standards.md. `architecture/dependencies` as installed (dev-main before Standards PR #4) still says "an optional integration is never in `require`". Keen in `require` follows the suite direction that Standards PR #4 writes down; add a `docs/agent/standards-feedback.md` row if PR #4 is not merged when this builds.

## Out of scope

- Impex's own v3 migration, and any change to `src/Impex/ImpexIntegration.php` beyond what Impex 3's API forces (none is expected).
- Moving Impex or Cortex into `require` (see the open question).
- Atrium module source changes (`atrium/src`); only a rebuild if `client/src` changes.
- Any data migration: Keen stores package keys and morph names, not moved class names.

## Risks and open questions

- **Blocked on Impex v3.** `require-dev` needs `refactor-circus/impex` `^3.0`, and the Impex tests need Impex built on Keystone 3. The build waits for the Impex v3 job worktree. The Showroom PR must not merge before Keystone, Keen, Cortex and Impex v3.0.0 are tagged, or `main` stops installing for other packages' jobs.
- **Keen's provider must be loaded.** `Keen::audits()` resolves Keen's `AuditTrail`. A host that excludes Keen from package discovery would fail in Showroom's `booted()` guards. Keen is required, so this is a supported-configuration note for UPGRADE.md, not a guard.
- **The OpenAPI history operation now comes from Keen's controller.** Scramble may describe its 404 or other responses differently, for example "No audit log is available." in place of "…installed…". Commit what the export produces. If the operation disappears from `openapi.json`, stop and record it as a decision; it is part of the documented API.
- **Hosts start recording.** In 2.x Keen was optional; in 3.0 every host has it. UPGRADE.md must say so, with the opt-out.
- Open question for the user (not decided here): should Impex move from `require-dev`/`suggest` into `require`, per the "require the siblings you integrate with" direction? See the job report.
