# Keen 4 history and lock refresh — Shaping Notes

## Scope

Adopt Keen 4.0 in Showroom and refresh the local lock. Keen 4 stops adding a history route and MCP tool to other packages, so Showroom serves its own (`Keen::historyRoutes('showroom')` in its API group, `Keen::historyTools('showroom')` inside the ToolSearch group in `ShowroomServer::createContext()`), behind strict `showroom.keen.history.routes` / `.mcp` flags. Fix tests that expected injected history (including a test helper that read Keystone's `McpHooks`), and guard the suite against stray HTTP calls. The refreshed lock moves `laravel/framework` from 13.39 to 13.48.

## Decisions

Decided during build, pending owner review:

- **No backwards compatibility** (owner instruction): require `refactor-circus/keen` `^4.0` only.
- **Both flags default on**: Showroom's API and MCP are behind `auth:api`.
- **Route registered from `ShowroomServiceProvider::boot()`** through `loadApiRoutesFrom(closure)`, since history spans every domain.
- **`createContext()` now rebuilds the ToolSearch group from `TOOLS` every time** (minus transfer tools while Impex transfers are off, plus Keen's history tool), instead of filtering `$this->tools` in place; building a context twice adds the history tool once.
- **McpHooks found in tests only**: `tests/Pest.php` `showroomHistoryTool()` read `McpHooks::toolsFor()`. Replaced with `Keen::historyTools('showroom')`; `src/` never used McpHooks. AGENTS.md now says never to use it.
- **Cortex no longer offers the history tool**: Cortex pulls `ShowroomServer::TOOLS` only.
- **No `redact()` to replace**: Showroom never called it.
- **Local linking mirrors the Keen 4 and Keystone worktrees** (symlinked Keystone breaks Scramble's inference and `openapi.json` drifts); Keen 4 is inline-aliased `as 3.1.99` in the gitignored `composer.local.json` so Cortex 3.2 / Impex 3.0.2 (`keen ^3.0`) resolve.
- **Branch alias unchanged**; the major release number is the owner's call.

## Context

- Keen 4 README / UPGRADE.md "Upgrading to 4.0" (worktree `Keen--2026-12-18-1750-history-is-opt-in-per-package`).
- Sibling adoption in Polycart (`Polycart--2026-12-18-1805-keen-4-history-and-lock-refresh`) for the same pattern.

- No UI surface; no visuals.

## Standards

- architecture/configuration — New `keen.history.*` config keys
- architecture/dependencies — `refactor-circus/keen` `^4.0`
- http/routes — History route in the package API group
- testing/test-layers — Feature, mode and Cortex tests
