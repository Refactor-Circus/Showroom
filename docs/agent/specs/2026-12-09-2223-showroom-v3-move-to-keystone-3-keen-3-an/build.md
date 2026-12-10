# Build

## Group 1 (salvaged)

The build agent for Group 1 ended without a result. No index lock, merge or rebase was in progress.

### What I found

The agent had left Group 1 uncommitted and mostly done:

- `composer.json` was already moved to v3: Keystone, Keen and Impex `^3.0` in `require`, Cortex `^3.0` in `require-dev`, `suggest` with only `laravel/scout`, and branch alias `3.0.x-dev`.
- `composer.local.json` was installed (gitignored). `vendor/refactor-circus/{keystone,keen,cortex,impex}` are symlinks to the v3 job worktrees.
- The `Keen` testsuite was gone from `phpunit.xml.dist`, `KeenTestCase` was deleted and `tests/Keen/*` was moved to `tests/Feature/Keen/` (staged).
- `TestCase` loads `KeenServiceProvider`. It loads Keen's and Impex's migrations through `ReflectionClass`, with no `NullAuditTrail`.
- The 9 domain providers use Keen's `AuditHooks` behind `Keen::audits('showroom')`, and the 8 Transfer events use Keen's `UnauditedActionEvent`.
- `ShowroomServiceProvider` had dropped `registerCortex()`, `loadHistoryRoutes()` and the history rule in `definition()`, and added `registerHistoryRule()`.
- Tests were written: the `ArchTest` scan, `McpTest`, `PolicyTest`, `ServiceProviderTest`, `tests/Feature/Keen/HistoryTest.php`, `CortexTest` on Cortex 3, the settings-summary list and single-string cases, the Keen imports, and `showroom.audit.enabled` set false in the 13 query-count and performance files.

These were still open:

- `ListShowroomHistoryTool` still existed and was still in `ShowroomServer::TOOLS`.
- `ShowSettingsSummaryAction` still read `routes.middleware` itself.
- The config banners had not been changed.
- No `standards-feedback.md` row had been added.
- PHPStan failed on the history rule closure. The Keen facade's `Closure $rule` does not carry the subject type, so `$subject` read as `string` rather than `class-string<Model>`.
- Pint failed on import order in the 8 events and `ImportExportTest`.

### What I committed

- I deleted `src/Mcp/Tools/ListShowroomHistoryTool.php` and its `TOOLS` entry (84 tools now). The server docblock and instructions now name the history tool as Keen's. The "With Impex installed" wording is left for Group 2.
- The history rule is now a private `allowsHistory()` method typed `Model|class-string<Model>|null`. `registerHistoryRule()` passes it to `Keen::authorizeHistory('showroom', …)`, as Impex v3 does. The rule itself is unchanged.
- `ShowSettingsSummaryAction` reports `routes.middleware` as `$package->routeMiddleware()`.
- `config/showroom.php`: I reworded the `routes.middleware` banner (a list of strings, anything else falls back to `['api', 'auth:api']`), the `audit` banner (Keen serves the route and tool) and the `cortex` banner (Cortex offers the server and tools itself). The sections and their defaults are unchanged.
- `docs/agent/standards-feedback.md`: added a row for Keen and Impex in `require` (`architecture/dependencies`), because Standards PR #4 is not in the installed standards.
- I ran Pint on the flagged files (import order only).
- `composer analyse` and `composer lint:check` pass.

`CortexTestCase` had no Keen wiring and is unchanged.

### What is left

- 1.7: `composer test:types` and `vendor/bin/pest` were not run here. The gate runs the suite after the build.
- The `ArchTest` scan still lacks `ImpexMissingException` and `class_exists(ImpexServiceProvider`. Those needles are Group 2's (task 2.1).

## Group 1

This retry finishes task 1.7 only. Tasks 1.1 to 1.6 are committed in the salvaged section above and are unchanged.

### Files

No source or test files changed. Only `tasks.md` (1.7 ticked) and this file.

### Tests

- `composer analyse`: PHPStan passed with 0 errors.
- `composer lint:check`: Pint passed.
- `composer test:types`: type coverage is 100.0 %.
- `vendor/bin/pest` was not run here, as the job prompt said. The gate runs it after the build.

### Deviations

None beyond the `architecture/dependencies` row in `docs/agent/standards-feedback.md` (Keen and Impex in `require`), which came with the salvaged work.

## Group 2

Require Impex, with a transfers switch (criteria 1, 15, 16).

### Files

- `src/Impex/ImpexIntegration.php`: `enabled()` replaces `active()`. It returns `flag('transfers.enabled', true)` on the `showroom` package, and false when `showroom.impex.enabled` is `false` (D-004). The `class_exists()`/`getProvider()` guard is gone, and so is `webhooks()`'s `class_exists(StreamRegistry::class)`. `start()` throws `TransfersDisabledException`.
- `src/Domains/Transfer/TransferServiceProvider.php`, `src/Mcp/ShowroomServer.php` (`createContext()`), `StartImportAction` and `StartExportAction` ask `enabled()`. `StartExportAction` now checks before it starts the run, as `StartImportAction` does. The server instructions say "Unless transfers are switched off" where they said "With Impex installed".
- `src/Domains/Transfer/Exceptions/TransfersDisabledException.php` (new; final, extends `ShowroomException`, status 501, message `showroom::showroom.transfers_disabled`). `ImpexMissingException.php` is deleted.
- `lang/en/showroom.php`: `transfers_disabled` replaces `impex_missing`.
- `config/showroom.php`: a `transfers` section (`SHOWROOM_TRANSFERS_ENABLED`) with its banner, right before `impex`. `impex.enabled` is removed. The `impex` banner says Impex is required and points to `transfers.enabled`.
- `atrium/types/impex-schema.d.ts`: replaced with Impex v3's `client/src/schema.d.ts`. It differed: Impex v3 adds the message body and replay paths, and `owners`/`steps` on `RunResource`. The copy is exact, so the old header comment (which said Showroom does not depend on Impex) is gone. `atrium/types` is not among the inputs of the `dist/atrium` build hash, so no rebuild was needed.
- `atrium/test/assets/support.ts` (**outside the group's file list**): the `run()` fixture was checked with `satisfies TransferRun & RunResource`. That failed the typecheck once `RunResource` gained `owners` and `steps`, which the module's `TransferRun` omits. The fixture now builds a whole Impex `RunResource` (with `owners: []` and `steps: []`) and returns it as a `TransferRun`. This is a test fixture, not module source, and it is not a build-hash input.

### Tests

- `tests/Feature/ComposerTest.php` (criterion 1): Keystone, Keen and Impex `^3.0` are the only suite packages in `require`. `require-dev` has Cortex `^3.0` and neither Keen nor Impex. `suggest` is only `laravel/scout`. The branch alias is `3.0.x-dev`. These replace "suggests Keen".
- `tests/Feature/Impex/TransfersSwitchTest.php` (criterion 15, new). A trait in the file overrides `defineEnvironment()`. It switches product webhooks on for every test, and boots with `transfers.enabled` false for tests in the `transfers-off` group, or with a legacy `impex.enabled` false for tests in the `impex-disabled` group. Routes, tools, flows and webhooks are therefore read at boot. The cases:
  - on by default, everything is served;
  - off, `POST /showroom/imports` and `/exports` answer 404, no transfer tool is offered, there is no `showroom:*` flow and no `showroom.products` stream;
  - off, `StartExportAction` throws `TransfersDisabledException` with the translated message, and the exception renders 501;
  - switched off after boot, the export route answers 501 with that message;
  - a legacy `impex.enabled` false is off too.
- `ImportExportTest`: "says so when Impex is switched off" is deleted.
- `tests/ArchTest.php`: the scan also looks for `ImpexMissingException` and `class_exists(ImpexServiceProvider`. The layering rule's comment now says Impex is a dependency kept behind one seam.
- `tests/Feature/SuiteConfigTest.php`: `transfers.enabled` is true by default, `impex` has no `enabled`, and `transfers` sits right before `impex`.
- Results:
  - `composer analyse`: PHPStan, 0 errors.
  - `composer lint:check`: Pint passed.
  - Atrium module: `pnpm typecheck` passes, and `pnpm test` passes with 383 tests (pnpm 10.18.0 through npx; pnpm is not on PATH).
  - The four changed or new PHP test files, run on their own: 49 passed.
  - The full `vendor/bin/pest` was not run, as the job prompt said. The gate runs it.

### Deviations

- `atrium/test/assets/support.ts` was changed outside the group's file list, to keep criterion 16's typecheck green (see Files).

## Group 2 (salvaged)

The build agent for Group 2 ended without a result. No index lock, merge or rebase was in progress.

### What I found

All of Group 2 was done but uncommitted: the source, config, lang and test changes above, `ImpexMissingException.php` deleted (staged), `TransfersDisabledException.php` and `TransfersSwitchTest.php` new, tasks 2.1 to 2.6 ticked, and the "Group 2" section above written. The only leftover name hits are `ArchTest`'s needles and `CortexTest`'s calls to Cortex's own `active()`.

One thing had gone stale: `atrium/types/impex-schema.d.ts` no longer equalled the Impex v3 worktree's `client/src/schema.d.ts`. Impex had regenerated its client since. It now adds `DeliveryResource` and `RunStepResource`, types `owners` and `steps` on `RunResource` as optional resource lists (they were `string[]`), and types the paginated `data` lists.

### What I committed

- I copied the Impex v3 schema again, so the file is now identical to Impex's copy (criterion 16).
- The rest of the group's files are committed as the agent left them.
- Checks I ran:
  - Atrium module: `pnpm typecheck` passes, and `pnpm test` passes with 383 tests.
  - `composer analyse`: PHPStan, 0 errors.
  - `composer lint:check`: Pint passed.
  - `vendor/bin/pest` was not run, as the job prompt said. The gate runs it.

### What is left

- `atrium/test/assets/support.ts` is still modified and **not committed**, because it is outside this group's file list. The typecheck above ran with it in place. Now that `owners` and `steps` are optional in Impex's `RunResource`, the original `satisfies TransferRun & ImpexSchemas['RunResource']` may typecheck again, so the change may no longer be needed. Someone with that file in scope should either commit it or revert it, then re-run `pnpm typecheck`.

## Group 3 (salvaged)

The build agent for Group 3 ended without a result. No index lock, merge or rebase was in progress.

### What I found

Most of Group 3 was done but uncommitted:

- `DocsTest` had the new cases:
  - the absent names, with the forbidden strings split so that `ArchTest`'s scan does not count them;
  - no optional-Impex wording;
  - the Keen, Cortex, `routes.middleware`, Impex and `transfers.enabled` statements;
  - CLAUDE.md equal to AGENTS.md, plus the v3 wiring;
  - the CHANGELOG `[Unreleased]` v3.0.0 entry;
  - the `UPGRADE.md` heading and its required content.
- `openapi.json`, `client/src/schema.d.ts` and `client/dist/schema.d.ts` were regenerated, and `dist/atrium/build.json` carried a new hash.
- README, the five docs pages, the Boost SKILL.md, AGENTS.md and the CHANGELOG `[Unreleased]` section were rewritten for v3. `CLAUDE.md` is a symlink to `AGENTS.md`, so the two files are identical.
- `UPGRADE.md` did not exist.

### What I committed

- 3.2: I re-ran `composer client:generate`. The output is byte-identical to what the agent left: `openapi.json` sha256 `26772314…`, which matches the client's stamp. `GET /history` (`showroom.history.index`) is still in `openapi.json`. I recomputed the Atrium sources hash the way `AtriumModuleTest` does, and it matches `dist/atrium/build.json` (`3292b4b5…`).
- 3.3: The install steps in README, `docs/01-installation.md`, `docs/12-impex.md` and SKILL.md said `php artisan migrate` creates Impex's tables. That is wrong: Impex 3's provider only publishes its migrations, and Keen's loads its own. They now add `php artisan vendor:publish --tag="impex-migrations"` before `migrate`. The rest of the agent's doc changes are committed as they were.
- 3.4: I wrote `UPGRADE.md`, "Upgrading to 3.0 from 2.x", in the same shape as Impex's guide. It covers:
  - requiring Showroom 3 with Keystone, Keen and Impex 3 (and Cortex 3 if used);
  - Keen's and Impex's migrations, and keeping their providers discovered;
  - the `showroom.audit.enabled` opt-out;
  - `showroom.transfers.enabled` and `TransfersDisabledException`;
  - the history route and tool, now served by Keen, and `route:cache`;
  - the removed tool class (84 tools);
  - the Keen audit seams;
  - Cortex without registration;
  - `routes.middleware` as a list of strings;
  - published config (moving `impex.enabled`), and no data upgrade.

  The agent's CHANGELOG entry is committed as it was.
- Pint passes on `tests/Feature/DocsTest.php`.

### What is left

- 3.5: `composer test` and `vendor/bin/pest` were not run, as the job prompt said. The gate runs them.
- `atrium/test/assets/support.ts` is still uncommitted (see Group 2 (salvaged)).

## Group 3

This retry finishes task 3.5 only. Tasks 3.1 to 3.4 are committed in the salvaged section above and are unchanged.

### Files

No source, docs or test files changed. Only `tasks.md` (3.5 ticked) and this file.

### Tests

- `composer test` and `vendor/bin/pest` were not run here, as the job prompt said. The gate runs them after the build, and 3.5 is ticked on that basis.

### Deviations

None.

### Still open

- `atrium/test/assets/support.ts` is still modified and not committed. It is outside every group's file list. Whoever owns it should commit or revert it, then re-run the Atrium module's `pnpm typecheck` (criterion 16).

## Rework round 1

This round fixes the gate's Pest failures (round-1/gate.md).

### Fixes

- **Local MCP server on, and `mcp.local.enabled` true** (`SuiteConfigTest`, `SettingsSummaryApiTest`, `ShowSettingsSummaryActionTest`). These had one root cause, and it was not in the code. Building the workbench had written a `.env` with `APP_ENV=local` into Testbench's skeleton (`vendor/orchestra/testbench-core/laravel/.env`). Testbench loads that file, so `env('APP_ENV') === 'local'` turned local MCP on in every test. `phpunit.xml.dist` (**outside the findings' files**) now sets `APP_ENV=testing`, as a Laravel app's `phpunit.xml` does. Dotenv does not override a variable that is already set, so the suite runs as `testing` even with that `.env` in place. I left the `.env` where it was, so the fix was tested with it present.
- **`OutputSchemaTest` count** (D-007). The fixed count of 85 is gone. The test now checks the real property: every declared tool answers with structured content (`count(ShowroomServer::TOOLS)`). Keen's history tool is not declared, so it is not counted.
- **`CortexTest` "tagged showroom"**: not fixed. It needs a decision (see below). The assertion now collects the untagged tool names and compares that list with `[]`, so a failure names the tools.

### Open decision: Showroom's channel tools clash with Impex's in Cortex

Impex is now always loaded (D-001), and Cortex 3 picks up every suite package by itself. Impex's server also declares `list-channels-tool`, `show-channel-tool`, `create-channel-tool`, `update-channel-tool` and `delete-channel-tool`. Cortex keeps the first registration of a tool name and skips any later one, logging it and listing it in `Cortex::packages()->skipped()` (Cortex README). Impex's provider registers before Showroom's, both in the tests and in a host (Composer discovery order), so Cortex agents get Impex's channel tools under those names, and Showroom's five are not offered. Each package's own MCP server is not affected. Fixing this means choosing between renaming tools (a public API change), changing Impex, or limiting it with config. That choice is returned to the user.

### Tests

- `composer test:unit`: 1154 tests, 1153 passed, 1 failed: `CortexTest` "offers every declared Showroom tool … tagged showroom" (line 46). The untagged tools are the five channel tools listed above.
- `composer analyse`: PHPStan, 0 errors.
- `composer lint:check`: Pint passed.

## Rework round 1 (after D-008, D-009)

This round fixes the two gate blockers that were left after D-008 and D-009 were decided.

### Fixes

- **`CortexTest` (criterion 8, D-008).** Cortex 3 (with D-014, as installed from the Cortex worktree) now registers every pulled package tool as `{key}__{tool}`. That is why the registry held none of Showroom's bare names. `tests/Cortex/CortexTest.php` now expects `showroom__{tool}` for every entry in `ShowroomServer::TOOLS`, tagged `showroom`, and `showroom__list-showroom-history-tool` while Showroom audits. It also asserts that `Cortex::packages()->skipped()` lists nothing of Showroom's: none skipped, as D-008 states. `showroom.cortex.tools` and published description overrides still use the bare name, so the config-limit case lists bare names and checks the namespaced names in the registry. The agent-call, description and "turned off" cases use `showroom__…` names. No code changed.
- **`openapi.json` stale (criterion 10, D-009).** The suite siblings were already installed as copies (`symlink: false` in `composer.local.json`), and their `src/` matched the worktrees. `composer client:generate` regenerated `openapi.json` and `client/` from that install. Every list endpoint now has its item type back (`Array of \`XResource\``, `$ref` items). The new `CatalogSearchResultResource`, `FamilyAttributeResource` and `VersionSummaryResource` schemas appear, and `GET /history` is still documented. Impex's `RunResource`, which Showroom's transfer routes return, now exports with plain `string` fields where it used to have enums and nullables. This is what Scramble infers in this install, and the OpenApi test compares the file with this same export, so it is committed as produced (spec Risks: "Commit what the export produces").
- **Atrium rebuild (criterion 10).** `client/src` changed, so `npm --prefix atrium run build` was run. Only `dist/atrium/build.json` (its input hash) changed. `AtriumModuleTest` passes, and `vue-tsc --noEmit` in `atrium/` passes.

### Tests

- `composer test:unit`: 1154 tests, all passed, including the Cortex, RenamedTables and OpenApi suites.
- `composer analyse`: PHPStan, 0 errors. `composer lint:check`: Pint passed. `composer test:types`: 100.0 %.

### Still open

- `atrium/test/assets/support.ts` is still modified and not committed: the same leftover noted under Group 3. Typecheck passes both with it and without it, because `owners` and `steps` are optional in Impex's `RunResource` type. Its owner should commit or revert it.

## Rework round 2

### Fixes

- **Leftover `atrium/test/assets/support.ts` (hygiene).** Reverted, not committed. The change was only ever needed while `owners` and `steps` were required in Impex's `RunResource`; they are optional now, so the original `satisfies TransferRun & ImpexSchemas['RunResource']` fixture typechecks, and keeping the branch diff to the files the groups list is the smaller change. The worktree no longer has uncommitted source changes, which closes the item under "Still open" in round 1.

### Tests

- `composer test:unit`: 1154 tests, all passed.
- Atrium `vue-tsc --noEmit -p tsconfig.json`: passed. Atrium `npm --prefix atrium run test`: 35 files, 383 tests, all passed.
