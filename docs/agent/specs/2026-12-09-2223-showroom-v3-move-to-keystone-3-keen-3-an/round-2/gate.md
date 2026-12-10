VERDICT: PASS

# Gate, round 2

- `composer test`: passed. PHPStan 0 errors, Pint passed, type coverage 100%, Pest 1154 tests / 7747 assertions passed (the Arch, Feature, Unit, Cortex, RenamedTables and OpenApi suites).
- `composer lint:check`: passed.
- `composer exec ringside check`: "ringside: check passed."

## Criteria

1. tests/Feature/ComposerTest.php: "requires Keystone, Keen and Impex 3 as its suite packages", "develops against Cortex 3, and neither Keen nor Impex, which it requires", "suggests only Laravel Scout", "aliases dev-main to 3.0.x-dev".
2. tests/ArchTest.php source scan; src/Mcp/Tools/ListShowroomHistoryTool.php deleted.
3. 9 domain providers guard with `Keen::audits('showroom')`; tests/Feature/Keen/AuditHooksTest.php; tests/TestCase.php loads Keen; the perf/query files listed in the spec switch audit off.
4. ImportExportTest, UpsertAttributeOptionsFlowTest, UpsertOwnersFlowTest (Keen UnauditedActionEvent).
5. PolicyTest; tests/Feature/Keen/HistoryTest.php ("lets Keen decide its history...", "refuses one product's history...").
6. tests/Feature/Keen/HistoryTest.php ("serves showroom.history.index...", "offers its history over the API and MCP...", "offers no history once showroom.audit.enabled is off"); ServiceProviderTest; McpTest.
7. McpTest and tests/Cortex/CortexTest.php.
8. tests/Cortex/CortexTest.php (all cases, D-008 namespacing).
9. tests/Feature/Catalog/ShowSettingsSummaryActionTest.php; SuiteConfigTest; config/showroom.php banners.
10. openapi.json and client/ regenerated; tests/OpenApi/OpenApiTest.php; dist/atrium rebuilt, AtriumModuleTest.
11. tests/Feature/DocsTest.php ("names no Keystone 2 audit...", "says Keen is a dependency...", "says Cortex offers...", "says routes.middleware...", "says Impex is a dependency...").
12. DocsTest ("announces v3.0.0 under Unreleased...", "has an upgrade guide from 2.x...").
13. DocsTest ("describes the v3 wiring in CLAUDE.md and keeps AGENTS.md identical").
14. `composer test` passed.
15. tests/Feature/Impex/TransfersSwitchTest.php (all five cases).
16. atrium/types/impex-schema.d.ts refreshed; AtriumModuleTest.

## Notes

- Uncommitted working-tree change in atrium/test/assets/support.ts; commit or discard it before the PR.
