# Decisions

## D-001: Keep Impex optional or require it?
- Choice: Require it. `refactor-circus/impex` `^3.0` moves into `require` and out of `require-dev` and `suggest`. `ImpexIntegration::active()` and its `class_exists()`/`getProvider()` guard go, and so does every "Impex unavailable" mode: `ImpexMissingException`, the `impex_missing` string, and the `TRANSFER_TOOLS` filter keyed on Impex being present. A new `showroom.transfers.enabled` flag (`SHOWROOM_TRANSFERS_ENABLED`, on by default, read with `Package::flag()`) lets apps switch transfers off the suite way. It is documented in the config banner and UPGRADE.md. `atrium/types/impex-schema.d.ts` is refreshed from Impex v3's client if it changed.
- Rationale: user decision. They rejected the recommended option (keep Impex optional) in favour of the suite direction: require the siblings you integrate with, and switch parts off in config.
- Date: 2026-12-09
- Raised by: spec review (open question in the job report)

## D-002: How do the tests load Keen?
- Choice: The base `TestCase` loads Keen's provider and migrations, like every suite package. It does NOT bind `NullAuditTrail`. Files where query counts or performance matter set `showroom.audit.enabled` false. History tests stay in the main suite. `KeenTestCase` and the separate `Keen` test suite go, and their tests move into `tests/Feature/Keen/`.
- Rationale: user decision, applied suite-wide. Keen is required and package discovery always loads it, so the tests boot as a host does.
- Date: 2026-12-09
- Raised by: shaping (it replaces the shaped `NullAuditTrail` design)

## D-003: Whose history permission guards Showroom's history?
- Choice: Showroom keeps its own `showroom.history.view`, plus `view`/`viewAny` on the subject, registered with `Keen::authorizeHistory('showroom', …)` from `boot()`. Every package has its own history permission.
- Rationale: user decision, applied suite-wide.
- Date: 2026-12-09
- Raised by: user

## D-004: What happens to `showroom.impex.enabled` and the "Impex missing" answer once transfers have a flag?
- Choice: `transfers.enabled` replaces `impex.enabled` as the one switch, and the shipped config drops `impex.enabled`. A published config whose `impex.enabled` is false still turns transfers off, and UPGRADE.md says to move it. While transfers are off:
  - no Transfer route is loaded;
  - the transfer tools are not offered;
  - no flows or webhooks are registered;
  - starting a run from code throws `TransfersDisabledException`. It replaces `ImpexMissingException`, keeps the 501 status and has a new `transfers_disabled` message.
  The other `impex.*` keys (chunk, feeds, webhooks …) stay.
- Rationale: the most conservative reading of D-001. One switch, no silent re-enabling of transfers a host had turned off, and the same status code for clients.
- Date: 2026-12-09
- Raised by: spec update after D-001 (assistant's choice; the user can overrule it before approving)

## D-005: Confirm D-004 (rename `showroom.impex.enabled` to `showroom.transfers.enabled`)?
- Choice: Rename, keep the old key: `transfers.enabled` matches Roster, and a published config with `impex.enabled` false still turns transfers off; `ImpexMissingException` becomes `TransfersDisabledException` (501).
- Rationale: user confirmed the recommended option at spec approval.
- Date: 2026-12-09
- Raised by: spec review (cross-package consistency)

## D-006: Tests that pick the package's routes by name prefix count Keen's `{key}.history.index`; how do they tell them apart?
- Choice: A route belongs to the package when its controller class is under the package's namespace, not when its name starts with `{key}.`. No hard-coded exclusion of Keen's route. Test files that need this change may be edited even when outside the group's file list.
- Rationale: user asked for the root fix across the suite (Atrium D-004, PennantPlus D-010): Keen registers routes in each package's group, so name prefixes no longer mean ownership.
- Date: 2026-12-09
- Raised by: build (Atrium, applied suite-wide)

## D-007: Tests that assert a fixed count of the server's declared tools break when the history tool class goes; how to fix them?
- Choice: Drop fixed counts of `TOOLS` where the count only guards against an empty selection (use `->not->toBeEmpty()` or assert the real property); where the count is the point, update it and say the history tool is now Keen's.
- Rationale: user asked for the root fix (Impex D-003): the history tool is still served, by Keen through McpHooks; only the declared list shrinks.
- Date: 2026-12-09
- Raised by: build (Impex, applied suite-wide)

## D-008: Showroom's channel and transfer tools share names with Impex's and Roster's; Cortex kept the first and skipped Showroom's. How is it resolved?
- Choice: Cortex namespaces every pulled package tool as `{key}__{tool}` (Cortex D-014, PR Refactor-Circus/Cortex#24). Showroom keeps its tool names. CortexTest expects Showroom's tools in Cortex's ToolRegistry as `showroom__{tool}`, tagged showroom, none skipped.
- Rationale: user chose the root fix in Cortex over renaming tools in packages.
- Date: 2026-12-09
- Raised by: build (rework round 1)

## D-009: openapi.json lost every list endpoint's item type under symlinked sibling installs.
- Choice: The job worktree installs the v3 siblings as copies (`symlink: false`), as CI does; the document is regenerated from that. No workbench change.
- Rationale: user's root fix (same as Roster, Impex).
- Date: 2026-12-09
- Raised by: assistant (cross-package check: 17 degraded list types)
