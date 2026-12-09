# Showroom v3: move to Keystone 3, Keen 3 and Cortex 3 — Shaping Notes

Ticket: [#22](https://github.com/Refactor-Circus/Showroom/issues/22). Release: v3.0.0, with the rest of the suite.

## Scope

Move Showroom to the v3 suite, following the "steps for packages" in Keystone's, Keen's and Cortex's UPGRADE.md:

- Composer: `refactor-circus/keystone` `^3.0`, `refactor-circus/keen` `^3.0` in `require`, and `refactor-circus/cortex` and `refactor-circus/impex` `^3.0` in `require-dev`. Branch alias `3.0.x-dev`. Keen and Cortex leave `suggest`.
- Audit seams: the `AuditHooks` imports in the 9 domain providers and the `UnauditedActionEvent` imports in the 8 Transfer chunk events move to Keen's namespace. `->audits()` guards become `Keen::audits('showroom')`.
- History: the rule moves from `definition()`'s `authorizeHistory()` to `Keen::authorizeHistory('showroom', …)` in `boot()`. `loadHistoryRoutes()`, `ListShowroomHistoryTool` and its `TOOLS` entry are dropped; Keen serves `GET /showroom/history` and `list-showroom-history-tool`.
- Cortex: drop `registerCortex()`. Cortex v3 offers Showroom by itself and reads `showroom.cortex.*` unchanged.
- `routes.middleware` must be a list of strings. The settings summary reports `Package::routeMiddleware()`, the middleware that is actually applied.
- Tests: the test cases, Keen and Cortex suites, history tests moved to where Keen is loaded, and the tool count goes from 85 to 84.
- Regenerate `openapi.json`, `client/` and `dist/atrium/` if the `/history` operation changes.
- Docs: README, docs/, the Boost skill, CLAUDE.md/AGENTS.md, CHANGELOG, and a new UPGRADE.md.

Not in scope: Impex's own v3 migration, and Showroom's `ImpexIntegration` beyond the constraint bump and imports.

## Decisions

- **Keen in `require`** (from the brief, step 3): Showroom registers audit hooks, emits `UnauditedActionEvent` events and keeps its own history rule, so it uses Keen's API.
- **Cortex in `require-dev` only** (Cortex UPGRADE, "Suite packages"): Showroom calls nothing in Cortex. `suggest` drops it.
- **Impex stays optional** (`require-dev` and `suggest`, still behind `ImpexIntegration::active()`): this migration does not change how Showroom integrates with Impex. Whether to move it into `require` is an open question for the user.
- **Keen in the test cases**: the base `TestCase` keeps Keen's provider out, so the Feature suites and their query-count performance tests do not record audit entries. It binds Keen's `NullAuditTrail` instead, so `Keen::audits('showroom')` is false there, as "Keen absent" was in 2.x. Tests of the history route and tool need Keen's provider, so they move to the `Keen` suite (`KeenTestCase`). `CortexTestCase` loads Keen's provider and migrations, because Cortex 3 requires Keen and writes entries.
- **Same history rule**: the rule needs `showroom.history.view`, plus `view` on a model or `viewAny` on a class subject. It is registered with Keen from `boot()` and reads the package through `$this->package()`.
- **The config keeps its `audit` and `cortex` sections**: Keen and Cortex read them. Only their banners are reworded.

## Context

- **Visuals:** None.
- **References:** see references.md.
- **Product alignment:** Showroom stays a JSON API and MCP package. Moving the history endpoint to Keen keeps its path, name and middleware.

## Standards

architecture/dependencies, architecture/service-providers, architecture/configuration, architecture/public-api, testing/arch-tests, testing/test-layers, http/routes (see standards.md).
