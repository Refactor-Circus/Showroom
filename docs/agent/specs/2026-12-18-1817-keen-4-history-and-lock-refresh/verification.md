# Verification: Keen 4 history and lock refresh

Date: 2026-12-18 · Result: PASS

| Check | Result | Detail |
| --- | --- | --- |
| Criterion 1: `composer | pass | tests/Feature/ComposerTest.php "it requires Keystone 3, Keen 4 and Impex 3 as its suite packages"; composer.local.lock: keen 4.0.0, keystone 3.0.4, laravel/framework v13.48.0 |
| Criterion 2: `config/showroom | pass | config/showroom.php; tests/Feature/DocsTest.php "it documents every key the shipped config sets on the configuration page" |
| Criterion 3: With the routes flag on, `showroom | pass | tests/Feature/Keen/HistoryTest.php "it serves showroom.history.index at /showroom/history behind Showroom's route middleware" |
| Criterion 4: With the routes flag off at boot, no history route is registered | pass | tests/Modes/HistoryOff/HistoryOffTest.php "it registers no history route while showroom.keen.history.routes is off" |
| Criterion 5: Tool search finds `list-showroom-history-tool` once while the MCP flag | pass | tests/Feature/Keen/HistoryTest.php "it offers its history over the API and MCP while Showroom audits", "it offers the history tool only while showroom.keen.history.mcp is the boolean true" (false, 'true', 1, null), "it adds the history tool once however often the context is built", "it offers no history once showroom.audit.enabled is off"; tests/Modes/HistoryOff "it offers no history tool ..." |
| Criterion 6: Transfer tools still drop out while Impex transfers are off | pass | existing transfer-off MCP tests in tests/Feature (green) |
| Criterion 7: History authorization is unchanged | pass | tests/Feature/Keen/HistoryTest.php "with authorization on" block |
| Criterion 8: Cortex no longer offers the history tool; no test or source uses McpHo | pass | tests/Cortex/CortexTest.php "it leaves Keen's history tool on Showroom's own server, out of Cortex"; `grep McpHooks src tests` empty |
| Criterion 9: The test base refuses stray HTTP requests | pass | tests/TestCase.php setUp `Http::preventStrayRequests()` |
| Criterion 10: Docs describe the change; `openapi | pass | tests/Feature/DocsTest.php; tests/OpenApi (green); README, docs/09-api.md, docs/10-mcp.md, docs/13-configuration.md, UPGRADE.md, CHANGELOG.md, AGENTS.md, boost skill |
| Tasks | pass | all boxes ticked |
| Full gate | pass | `composer test` exit 0 (PHPStan, Pint, type coverage 100%, 1161 tests) |
| Standards drift | pass | `vendor/bin/ringside check` exit 0 |

## Notes
- Local install only: the committed manifest needs Cortex and Impex releases that accept `keen ^4`.
- McpHooks was used by tests/Pest.php only; removed.
