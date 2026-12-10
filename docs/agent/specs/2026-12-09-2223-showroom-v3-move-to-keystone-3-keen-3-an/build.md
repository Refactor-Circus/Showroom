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
