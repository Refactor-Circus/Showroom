VERDICT: PASS

Gate (round 3):
- composer test: PHPStan 0 errors, Pint passed, type coverage 100%, Pest 1154 passed (7747 assertions).
- composer lint:check: Pint passed.
- composer exec ringside check: passed.

Criteria mapping (by test file; the full suite passes):
1. tests/Feature/ComposerTest.php (composer.json)
2. tests/ArchTest.php (source scan); ListShowroomHistoryTool.php deleted
3. tests/Feature/Keen/AuditHooksTest.php, tests/Feature/McpTest.php, tests/TestCase.php
4. tests/Feature/Impex/ImportExportTest.php, UpsertAttributeOptionsFlowTest.php, UpsertOwnersFlowTest.php
5. tests/Feature/PolicyTest.php, tests/Feature/Keen/HistoryTest.php
6. tests/Feature/ServiceProviderTest.php, tests/Feature/McpTest.php, tests/Feature/Keen/HistoryTest.php
7. tests/Feature/McpTest.php, tests/Cortex/CortexTest.php
8. tests/Cortex/CortexTest.php
9. tests/Feature/Catalog/ShowSettingsSummaryActionTest.php, tests/Feature/SuiteConfigTest.php
10. tests/OpenApi/OpenApiTest.php (openapi.json, client/, dist/atrium/build.json changed)
11. tests/Feature/DocsTest.php
12. tests/Feature/DocsTest.php (CHANGELOG, UPGRADE.md)
13. tests/Feature/DocsTest.php (AGENTS.md changed)
14. composer test passes
15. tests/Feature/Impex/TransfersSwitchTest.php, tests/ArchTest.php
16. atrium/types/impex-schema.d.ts updated; AtriumModuleTest passes in the suite
