# Spec review (fallback mode, one pass)

The spec was critiqued through three lenses in turn: scope, risk and testability. Every finding below that was not architectural has been fixed in spec.md. One item is left for the user and is in the job report (Impex in `require`).

## Scope

- Checked every hit of the brief's grep (39 files) against a criterion. The `docs/agent/specs/*` and `docs/agent/standards-feedback.md` hits are historical records and are left alone (criterion 11 excludes `docs/agent/`).
- Two findings from the grep's surroundings, added:
  - `PolicyTest`'s history case and `ServiceProviderTest`'s history case hit `/showroom/history` in the base `TestCase`, which no longer serves it. Criteria 5 and 6 move them to the Keen suite.
  - `dist/atrium/build.json` hashes `../client/src`, so regenerating the client can force an Atrium rebuild. Criterion 10 covers it.
- `CLAUDE.md` and `AGENTS.md` describe `registerCortex()`, `loadHistoryRoutes()` and `CortexIntegration::for()`. Added criterion 13, which also keeps the two files identical.
- Moving Impex into `require` is not part of this migration. It is listed under Out of scope and raised as an open question.

## Risk

- The base `TestCase` without Keen's provider would make `Keen::audits()` fail on the unbound `AuditTrail`. Fixed in the Design: the base case binds `NullAuditTrail`, and the Keen and Cortex cases do not.
- The query-count and performance tests would record audit entries if Keen were loaded everywhere. That is why the base case stays without Keen; the reason is recorded in shape.md.
- Cortex 3 requires Keen and writes entries, so `CortexTestCase` now loads Keen's provider and migrations (criterion 8).
- Keen's migrations path: the build installs through a path-repository symlink, so the Design loads them through `ReflectionClass`, as Cortex v3 does.
- Hosts now always run Keen. Criterion 12 requires the migration step and the opt-out in UPGRADE.md.
- The `/history` operation in the OpenAPI document now comes from Keen's controller. Risks say to commit what the export produces, and to stop if the operation disappears.
- Merge order: the PR waits for the Keystone, Keen, Cortex and Impex v3.0.0 tags (Risks; meta.yml `blocked_by`).

## Testability

- Criterion 3: stated that the negative path (no labels while not auditing) is held by review and PHPStan, not by a new test.
- Criterion 5: named the subject (`showroom_product` morph alias) and the abilities used in each case.
- Criterion 6: named the observable checks (`gatherMiddleware()` against `Package::routeMiddleware()`, the tool through tool search, 404 and not offered when auditing is off). Added the rule that tests must not import Keen's internal `ListHistoryTool`, which would clash with criterion 2's scan.
- Criterion 9: one test with a list and one with a single string.
- Criteria 11 and 12: named the DocsTest assertions.
- The calls to removed `Package` methods cannot be grepped reliably, so criterion 2 leaves them to PHPStan.

## After the user's decisions (D-001 to D-004)

The `NullAuditTrail` test design (Risk, first bullet) and the Impex open question are superseded: D-002 loads Keen in every test case, and D-001 requires Impex. See decisions.md and the spec.md Addendum.
