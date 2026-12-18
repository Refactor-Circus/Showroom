# Upgrade Guide

## Upgrading to 4.0 from 3.x

Showroom 4.0 runs on Keen 4.0, which no longer adds a history route or tool to other packages: Showroom serves its own.

1. **Require Keen 4.** `composer require refactor-circus/showroom:^4.0` brings `refactor-circus/keen` `^4.0`; follow Keen's upgrade guide for the host (drop `routes`, `mcp` and `except` from a published `config/keen.php`).
2. **History flags.** `GET /showroom/history` (`showroom.history.index`) and `list-showroom-history-tool` keep their path, names and rule and are on by default. Turn either off with `showroom.keen.history.routes` / `showroom.keen.history.mcp` (`SHOWROOM_KEEN_HISTORY_ROUTES`, `SHOWROOM_KEEN_HISTORY_MCP`); only the boolean `true` serves. Add the `keen` section to a published `config/showroom.php`, and re-run `php artisan route:cache`.
3. **Cortex agents no longer get the history tool.** Cortex pulls `ShowroomServer::TOOLS`; drop `showroom__list-showroom-history-tool` from agents.

## Upgrading to 3.0 from 2.x

Showroom 3.0 builds on Keystone 3.0, Keen 3.0, Impex 3.0 and Cortex 3.0. Keystone keeps only generic helpers; Keen owns auditing and serves every package's history; Cortex offers every suite package to its agents on its own. Keen and Impex become dependencies of Showroom. Showroom's routes, MCP tool names and config keys are unchanged, apart from `impex.enabled`, which `transfers.enabled` replaces.

### Applications

1. **Upgrade the suite in lockstep.** Showroom 3.0 requires `refactor-circus/keystone`, `refactor-circus/keen` and `refactor-circus/impex`, each `^3.0`, so every suite package you use needs its release on Keystone 3 first. Upgrade them together: `composer require refactor-circus/showroom:^3.0 refactor-circus/keystone:^3.0 refactor-circus/keen:^3.0 refactor-circus/impex:^3.0` (and `refactor-circus/cortex:^3.0` if you use Cortex), then `php artisan optimize:clear`. Showroom 3 brings Keystone 3, Keen 3 and Impex 3 with it; Cortex 3 stays optional.
2. **Run Keen's and Impex's migrations.** Both are always installed with Showroom now, and their service providers are discovered: keep them loaded, since a host that leaves either out of package discovery is not supported. Keen loads its own migrations; Impex's are published first. Run `php artisan vendor:publish --tag=impex-migrations` (skip it if Impex was already installed under 2.x and its migrations are in your app), then `php artisan migrate`, before Showroom's first write.
3. **Showroom's changes are now recorded.** Under 2.x Keen was optional; under 3.0 Keen records every change Showroom makes while `showroom.audit.enabled` is on, the default. To keep Showroom out of the audit log, set `showroom.audit.enabled` to `false` (`SHOWROOM_AUDIT_ENABLED=false`).
4. **Transfers are on unless you switch them off.** Imports, exports, feeds and product webhooks run through Impex in every host. Set `showroom.transfers.enabled` to `false` (`SHOWROOM_TRANSFERS_ENABLED=false`) to switch them all off: no Transfer route, transfer tool, `showroom:*` flow or product stream is registered, and `StartImportAction` and `StartExportAction` throw `RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException` (`501`). Code that caught `ImpexMissingException` catches `TransfersDisabledException`, and published translations rename `impex_missing` to `transfers_disabled`.
5. **The history route and tool keep their names, now served by Keen.** `GET /showroom/history` is still `showroom.history.index`, under `showroom.routes.prefix` and behind `showroom.routes.middleware`, and the MCP tool is still `list-showroom-history-tool`. The rule is unchanged: the caller needs `showroom.history.view`, and `view` on the record asked about (`viewAny` on its class once it is gone). With authorization on, a caller with `showroom.history.view` now gets `200` where 2.x answered `404` without Keen. The `404` texts are Keen's: `Auditing is turned off for this package.` while `showroom.audit.enabled` is off, and `No audit log is available.` when reading the audit log is switched off; a client that matched the 2.x text matches the status instead. Re-run `php artisan route:cache` after upgrading.
6. **References to the history tool class go.** `RefactorCircus\Showroom\Mcp\Tools\ListShowroomHistoryTool` is deleted and `ShowroomServer::TOOLS` lists 84 tools (it listed 85). Keen adds `list-showroom-history-tool` to Showroom's server while Showroom audits, so MCP clients need no change. Drop any import of the class and compare tool lists against `ShowroomServer::TOOLS`.
7. **The audit seams are Keen's.** Code that registered labels on Keystone 2's `AuditHooks` or checked Showroom's chunk and export-page events against Keystone 2's `UnauditedActionEvent` uses `RefactorCircus\Keen\Audit\AuditHooks` and `RefactorCircus\Keen\Contracts\UnauditedActionEvent`; see Keen's upgrade guide.
8. **Cortex 3 needs no registration.** When `refactor-circus/cortex` is installed, Cortex 3 offers Showroom's server, instructions, tool descriptions and tools on its own, read from `showroom.cortex` (`enabled`, `server`, `tools`, unchanged). Showroom registers nothing with it, and no longer suggests it. To keep Showroom out of Cortex, set `showroom.cortex.enabled` to `false` (`SHOWROOM_CORTEX_ENABLED=false`).
9. **`showroom.routes.middleware` must be a list of strings.** Showroom's routes, Keen's history route and the settings summary read it through Keystone 3's `Package::routeMiddleware()`, and any other value falls back to `['api', 'auth:api']`. A published single string such as `'api'`, which 2.x read as `['api']`, now runs behind `['api', 'auth:api']`: write it as a list (`['api']`) to keep the old behaviour.

### Published config

A published `config/showroom.php` keeps working. Move a published `impex.enabled` to the new `transfers.enabled` key: the shipped config drops `impex.enabled`, though a published `impex.enabled` set to `false` still switches transfers off. The other `impex.*` keys, and the `routes`, `audit` and `cortex` sections, keep their keys, env variables and defaults; only the banners above `routes.middleware`, `audit`, `cortex` and `impex` were reworded, and a `transfers` section was added before `impex`. Republish (`php artisan vendor:publish --tag=showroom-config --force`) to get them.

### Stored data

No data upgrade. Showroom's tables are unchanged, and Keen stores package keys and morph names, not class names, so audit entries written under 2.x read unchanged.
