# Release Notes

## [Unreleased](https://github.com/Refactor-Circus/Showroom/compare/v4.0.1...HEAD)

### Added

- Keen's audit of Showroom is behind the `showroom.keen` feature, on by default: with Pennant the flag decides, without it `showroom.audit.enabled` (`SHOWROOM_AUDIT_ENABLED`) does, as before.
- Every feature can be turned on and off with a [Laravel Pennant](https://laravel.com/docs/pennant) flag, `showroom.{feature}`, starting at its config switch. Without Pennant the config switches decide, as before. See "Features" in the README.
- Requires `refactor-circus/impex` `^4.1`.
- Every action fires a failed event, `...FailedActionEvent`, when it throws. The exception still reaches the caller.
- With Spotlight installed, the events in `showroom.spotlight.events` are tracked for signed-in users, behind the `showroom.spotlight` feature (`SHOWROOM_SPOTLIGHT_ENABLED`, on by default).

### Changed

- Requires `refactor-circus/keystone` and `refactor-circus/keen` `^4.1`.
- With Pennant installed, routes are always registered and answer 404 while their flag is off. Rebuild the route cache when upgrading. Without Pennant nothing changes.

## [v4.0.1](https://github.com/Refactor-Circus/Showroom/compare/v4.0.0...v4.0.1) - 2026-12-30

Released as v4.0.1, a patch release with no change for consumers.

### Changed

- Development tooling: the agent workflow plugin and its shared standards package are no longer dev dependencies (`require-dev`, the Composer repositories and plugins, CI, `.gitignore` and the agent hooks), and `AGENTS.md` points only at the package's own standards in `docs/agent/`.
- The old agent spec records under `docs/agent/specs/` are removed; git history keeps them.

## [v4.0.0](https://github.com/Refactor-Circus/Showroom/compare/v3.0.2...v4.0.0) - 2026-12-21

Released as v4.0.0, a major release.

### Breaking

- Require `refactor-circus/keystone` `^4.0` and `refactor-circus/impex` `^4.0` (and `refactor-circus/cortex` `^4.0` in `require-dev`). `dev-main` is now aliased to `4.0.x-dev`.
- Require `refactor-circus/keen` `^4.0`. Showroom serves its own history: `Keen::historyRoutes('showroom')` in its API group and `Keen::historyTools('showroom')` in `ShowroomServer::createContext()`, behind the new strict `showroom.keen.history.routes` / `showroom.keen.history.mcp` flags (both on by default). Cortex 4 reads the tools `ShowroomServer`'s context serves, so it offers `showroom__list-showroom-history-tool` while the flag is on. See [UPGRADE.md](UPGRADE.md).

### Changed

- The test suite refuses stray HTTP requests (`Http::preventStrayRequests()`), and no longer reads Keystone's `McpHooks` to find the history tool.
- Require `laravel/mcp` `^1.3`, up from its earlier minimum: past both fixed advisories (the OAuth redirect, fixed in 1.0.1, and the client redirect SSRF, fixed in 1.2.1).

### Fixed

- Composer no longer ignores `PKSA-4hy6-m98j-dz9f`, `PKSA-8qx3-n5y5-vvnd`, `PKSA-88pq-9bwm-q4nh`: Packagist has corrected those advisories' version ranges, so the ignore entries are no longer needed.

## [v3.0.2](https://github.com/Refactor-Circus/Showroom/compare/v3.0.1...v3.0.2) - 2026-12-10

### Changed

- Require `laravel/mcp` `^1.3`, up from its earlier minimum: past both fixed advisories (the OAuth redirect, fixed in 1.0.1, and the client redirect SSRF, fixed in 1.2.1).

### Fixed

- Composer no longer ignores `PKSA-4hy6-m98j-dz9f`, `PKSA-8qx3-n5y5-vvnd`, `PKSA-88pq-9bwm-q4nh`: Packagist has corrected those advisories' version ranges, so the ignore entries are no longer needed.

## [v3.0.1](https://github.com/Refactor-Circus/Showroom/compare/v3.0.0...v3.0.1) - 2026-12-10

### Changed

- Require Laravel `^13.46` (`laravel/framework`), up from `^13.35`.

### Fixed

- Composer could not install any Laravel 13 release: Packagist lists two advisories, `PKSA-4hy6-m98j-dz9f` and `PKSA-8qx3-n5y5-vvnd`, with version ranges that match every later release. `composer.json` now ignores those two IDs; the issues they describe were fixed in Laravel 13.27.0 and 12.1.1.

## [v3.0.0](https://github.com/Refactor-Circus/Showroom/compare/v2.1.0...v3.0.0) - 2026-12-09

Released as v3.0.0, with Keystone 3.0, Keen 3.0, Impex 3.0 and Cortex 3.0.

Showroom moves to the suite's 3.0 split: Keystone keeps only generic helpers, Keen owns auditing and serves every package's history, and Cortex offers every suite package to its agents on its own. Keen and Impex become dependencies, and `showroom.transfers.enabled` switches Impex transfers off. Showroom's routes, MCP tool names and config keys are unchanged, apart from `impex.enabled`, which `transfers.enabled` replaces. See [UPGRADE.md](UPGRADE.md).

### Breaking

- **The suite moves in lockstep.** `refactor-circus/keystone` is required at `^3.0` (it was `^2.1`), and `refactor-circus/cortex`, a development dependency, at `^3.0`. Every suite package an application uses needs its 3.0 release. The branch alias is `3.0.x-dev`.
- **`refactor-circus/keen` is required** (`^3.0`; it was suggested). Keen records Showroom's changes while `showroom.audit.enabled` is on (the default) and serves Showroom's history, so every host now records Showroom's changes and must run Keen's migrations. Set `showroom.audit.enabled` to `false` to keep Showroom out of the audit log.
- **`refactor-circus/impex` is required** (`^3.0`; it was a development dependency and a suggestion). Imports, exports, feeds and product webhooks are on in every host unless switched off, and Impex's migrations must run.
- **`showroom.transfers.enabled` replaces `showroom.impex.enabled`** (`SHOWROOM_TRANSFERS_ENABLED`, on by default). Off, no Transfer route, transfer tool, `showroom:*` flow or product stream is registered. The shipped config drops `impex.enabled`; a published config whose `impex.enabled` is `false` still switches transfers off.
- **`TransfersDisabledException` replaces `ImpexMissingException`.** `RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException` (still `501`) is thrown when a run is started while transfers are off, with the new `showroom::showroom.transfers_disabled` message; `ImpexMissingException` and the `impex_missing` string are gone. Code that caught the old class, or published translations with `impex_missing`, changes.
- **`RefactorCircus\Showroom\Mcp\Tools\ListShowroomHistoryTool` is removed**, with its entry in `ShowroomServer::TOOLS`, which now lists 84 tools (it listed 85). Keen adds `list-showroom-history-tool` to Showroom's server itself while Showroom audits, so MCP clients see the same tool name. Code or tests that name the class, or count 85 tools, change.
- **`showroom.routes.middleware` must be a list of strings.** The routes, Keen's history route and the settings summary read it through Keystone 3's `Package::routeMiddleware()`: any other value, a single string such as `'api'` included, falls back to `['api', 'auth:api']` (Showroom 2 read `'api'` as `['api']`).
- **The audit seams are Keen's.** The domain providers register their labels on `RefactorCircus\Keen\Audit\AuditHooks`, and the 8 chunk and export-page Transfer events implement `RefactorCircus\Keen\Contracts\UnauditedActionEvent` (both were Keystone 2's, which Keystone 3 no longer has).

### Changed

- Keen serves Showroom's history: `GET /showroom/history` keeps its path, its name (`showroom.history.index`) and its middleware (`showroom.routes.middleware`), and `list-showroom-history-tool` keeps its name. Showroom's rule is unchanged and is now registered with `Keen::authorizeHistory('showroom', …)` from `ShowroomServiceProvider::boot()`: `showroom.history.view`, then `view` on the record asked about (`viewAny` on its class once it is gone). With authorization on, a caller with `showroom.history.view` now gets `200` where 2.x answered `404` without an audit log.
- The history route answers Keen's `404` texts: `Auditing is turned off for this package.` while `showroom.audit.enabled` is off, and `No audit log is available.` when reading the audit log is switched off (it answered `No audit log is installed. Install refactor-circus/keen to record history.`). `openapi.json` and `@refactor-circus/showroom-client` are regenerated for them, and the Atrium module is rebuilt against the new client.
- Cortex 3 offers Showroom to its agents on its own: Showroom no longer registers itself with Cortex, and the `showroom.cortex` keys (`enabled`, `server`, `tools`) keep their meaning, read by Cortex. `refactor-circus/cortex` is no longer suggested.
- The settings summary (`GET /showroom/settings-summary`) reports `routes.middleware` as the routes run behind it, from `Package::routeMiddleware()`.
- The `routes.middleware`, `audit`, `cortex` and `impex` banners in `config/showroom.php` describe the 3.0 wiring, and a new `transfers` section sits before `impex`. No other key, env variable or default changes.
- The server instructions say "Unless transfers are switched off" where they said "With Impex installed".
- `atrium/types/impex-schema.d.ts` is refreshed from Impex 3's client.

## [v2.1.0](https://github.com/Refactor-Circus/Showroom/compare/v2.0.0...v2.1.0) - 2026-12-09

Showroom v2.1.0 is released with the rest of the suite to match Atrium 2.1, which rebuilt its front end on Nuxt 4 and moved its API to Laravel Passport. Showroom's Atrium module is rebuilt against the Atrium 2.1 SDK, and Showroom's JSON API and MCP web transport now sign in through Passport by default (user decision, 2026-12-04), as Atrium 2.1's page does.

### Breaking

- **The Atrium module needs Atrium 2.1.** `dist/atrium/` is built against the Atrium 2.1 SDK, so its `build.json` records shared API `2.0`. Atrium 2.1 loads it; Atrium 2.0 refuses a module built for shared API `2.x` (and Atrium 2.1 refuses the v2.0.0 module, built for `1.0`). The module's code is unchanged.
- **The API routes need Passport's `auth:api`.** `showroom.routes.middleware` changes from `['api']` to `['api', 'auth:api']`, and `showroom.mcp.web.middleware` from `[]` to `['api', 'auth:api']`. A guest now gets `401` from every API route, even with `showroom.authorization` off. A published config keeps its old value, and with it the old behaviour.
- **The HTTP API and the web MCP server are on by default, and the shared config sections follow one pattern across the suite** (user decision, 2026-12-07). `config/showroom.php` now opens with `routes`, `mcp`, `authorization`, `policies`, `audit` and `cortex`, in that order, each switch read from an env var (`SHOWROOM_ROUTES_ENABLED`, `SHOWROOM_MCP_WEB_ENABLED`, `SHOWROOM_MCP_LOCAL_ENABLED`, `SHOWROOM_AUTHORIZATION_ENABLED`, `SHOWROOM_AUDIT_ENABLED`, `SHOWROOM_CORTEX_ENABLED`). `mcp.web.enabled` changes from `false` to `true`, and `mcp.local.enabled` from `false` to on when `APP_ENV=local`. Both stay behind `auth:api`.
- **`showroom.authorization` is now `showroom.authorization.enabled`.** A published v2.0 config's plain bool `authorization` is still read. Every switch is read as a boolean (`"false"`, `"0"` and `"off"` are off) with a hard default when absent: routes, web MCP and authorization on, local MCP off. The settings summary reports them the same way.
- **Showroom requires `laravel/passport` (`^13.12`).** Composer installs it with Showroom.
- **The bundled policies check permissions instead of letting every signed-in user in** (user decision, 2026-12-04). Each asks a named ability, `showroom.{resource}.{action}`, through Keystone's `Permissions`: `view` for `viewAny` and `view`, then `create`, `update` and `delete`, for products, product models, families, family variants, attributes, attribute groups, attribute options, association types, categories, channels, locales, owners, owner types, flags and assets. Flag assignment asks `showroom.flags.assign`; approving and rejecting a product `showroom.products.review`, publishing and unpublishing `showroom.products.publish`; imports and exports `showroom.products.import` and `showroom.products.export` (they asked `create` and `viewAny` on products); the settings summary `showroom.settings.view` (it asked `viewAny` on products); the history route and tool `showroom.history.view`. Associations, versions, completeness scores and external ids still follow the record they belong to. With `showroom.authorization` on, a signed-in user without the ability now gets `403`. Policies an app swapped in through `showroom.policies` are unchanged.

### Upgrading to v2.1.0

1. Upgrade Atrium to 2.1 if you use it (`composer require refactor-circus/atrium:^2.1`); follow its upgrade notes. Then `composer require refactor-circus/showroom:^2.1` (with the suite's other packages at `^2.1`) and `php artisan optimize:clear`.
   
2. Install Passport: `php artisan passport:install`, give the `api` guard the `passport` driver in `config/auth.php` (`'api' => ['driver' => 'passport', 'provider' => 'users']`) and add `HasApiTokens` (and the `OAuthenticatable` contract) to your user model. Atrium 2.1's page runs `CreateFreshApiToken`, so the module calls Showroom's API with Passport's `laravel_token` cookie; scripts and other origins send a Passport access token. See the README's "Authentication".
   
3. If you published `config/showroom.php`, set `routes.middleware` to `['api', 'auth:api']` (and `mcp.web.middleware` if you serve MCP over HTTP), or keep another guard there on purpose (`['api', 'auth:sanctum']`).
   
4. Tests that call the API signed in with `actingAs($user)` on the session guard no longer reach it: sign in to the `api` guard (`actingAs($user, 'api')` or `Passport::actingAs($user)`).
   
5. Grant Showroom's permissions (the README's "Permissions" lists them). With refactor-circus/guardian, run `php artisan guardian:sync-permissions`, then grant the new `showroom.*` abilities to your existing roles; roles Guardian creates from now on get the defaults (`admin` every ability, `member` the catalog `view` abilities). Without a role store, define them on your app's Gate (`Gate::define('showroom.products.view', ...)`, or a `Gate::before()` that grants the `showroom.*` abilities to the right users), or every signed-in user is refused. In tests, grant them with Keystone's `FakePermissions::install()->grant($user, 'showroom.products.view')`.
   
6. If you published `config/showroom.php`, republish it (`php artisan vendor:publish --tag=showroom-config --force`) or edit it: move `'authorization' => true` to `'authorization' => ['enabled' => true]`, and set `mcp.web.enabled` (and `mcp.local.enabled`) as you want them; a published `false` keeps the web MCP server off. Without a published config, the web MCP server is now served at `mcp/showroom` behind `auth:api`; set `SHOWROOM_MCP_WEB_ENABLED=false` to keep it off.
   

### Added

- `ShowroomAbilities` declares every Showroom ability, with a description and its default roles, in Keystone's `Abilities` registry from `ShowroomServiceProvider::boot()`, so a role store can list, seed and grant them.
- `ProductPolicy` gains `transition`, `import` and `export`.

### Changed

- `openapi.json` and the TypeScript client (`@refactor-circus/showroom-client` 2.1.0, `pnpm add "github:Refactor-Circus/Showroom#v2.1.0&path:client"`) are regenerated: every API operation now documents its `401` answer, and the document's version is `2.1.0`.
- The suite's packages are required at `^2.1` (`refactor-circus/keystone`, and `refactor-circus/cortex`, `refactor-circus/impex` and `refactor-circus/keen` in development); `dev-main` aliases `2.1.x-dev`.
- The workbench signs in through Passport too: the `api` guard on the `passport` driver, keys made on first boot, and the workbench user signed in to the API.

## [v2.0.0](https://github.com/Refactor-Circus/Showroom/compare/v0.1.0...v2.0.0) - 2026-11-28

Showroom v2's PHP ships only its JSON API and MCP server. The Atrium plugin and its Blade screens are gone; Atrium v2 is the admin panel, loading Showroom's own Atrium front-end module, which calls the API through the typed client.

### Upgrading to v2.0.0

- **The Atrium UI is removed.** Showroom no longer registers an Atrium plugin, so its catalog pages, the import and export page, the dashboard widgets, the settings panel, global search, `@showroomCan` and the `showroom::` views are gone, with `src/Atrium` (`ShowroomPlugin`, `ScreenAccess`, `Badges`, `AuthorizesScreens` and the screen controllers). **Install Atrium v2 for a UI** (`composer require refactor-circus/atrium` at v2): it loads Showroom's Atrium module, which brings the screens back on top of Showroom's API. The Actions, JSON API and MCP server are unchanged.
- **`showroom.ui.*` and `showroom.atrium.*` are removed** from `config/showroom.php`. Delete them from a published config; nothing reads them.
- **`showroom.atrium.widget_cache_seconds` becomes `showroom.stats.cache_seconds`** (default `60`, `0` reads fresh), now caching the completeness figures of `GET /showroom/stats`. Move a published value to the new key.
- **`ShowroomSupportFeature` is removed** (`RefactorCircus\Showroom\Atrium\Features\ShowroomSupportFeature`, stored as `RefactorCircus\Showroom\Features\ShowroomSupportFeature`). Switching the Showroom UI on and off is Atrium v2's job now. Stored Pennant values under its name can be purged (`php artisan pennant:purge "RefactorCircus\Showroom\Features\ShowroomSupportFeature"`). `refactor-circus/pennantplus` is no longer suggested or used.
- **The `showroom-views` publish tag is removed.** Delete published copies under `resources/views/vendor/showroom`; nothing renders them. `--tag="showroom"` now publishes the config, migrations and translations.
- **`ProductStatus::badge()` is removed**, with the `Badges` colour map. Colour statuses in your own UI from `ProductStatus` values.
- `refactor-circus/atrium` is no longer suggested, required in development or held back by a `conflict`.
- Added for front ends: `GET /showroom/stats`, `GET /showroom/search` and `GET /showroom/settings-summary`, a committed `openapi.json` and the TypeScript client in `client/`; see Added below.

### Breaking

- **Products and owners are looked up by their ULID `id`**, not by identifier or code. This covers the API paths (`/showroom/products/{product}`, its versions, revert and transitions, and `/showroom/owners/{owner}`), the MCP `product` and `owner` arguments, and the show, update, delete, transition, versions and revert actions. URLs built from an identifier or an owner code, such as bookmarks, stored links and API clients, answer `404` after upgrading, and there's no fallback. Switch clients to the `id`, which every product and owner resource returns. To use slugs instead, set `showroom.lookup.products` and `showroom.lookup.owners` to `slug`. One request can pick the key with `?by=id` or `?by=slug`, or a `by` MCP argument. Identifiers and codes are never lookup keys. They still name records in request bodies and filters (`parent`, `owner`, associations, `?owner=`). Any `showroom.lookup` value other than `id` or `slug` throws when the app boots. Flags keep `/showroom/flags/{flag}` by code.
- **Read-only keys on update.** Product and owner resources gain `slug`, `effective_flags` and `external_ids_synced_at`, and product resources `effective_enabled`. A create or update that sends any of them is refused at that key (`422`). Clients that send a whole resource back on update must strip `slug`, `effective_flags`, `effective_enabled` and `external_ids_synced_at` first.
- **`ImportProductRow` is replaced by `UpsertProductChunk`.** `showroom:import-products` and `showroom:upsert-products` now write each chunk of `showroom.impex.chunk` records with one `UpsertProductsAction` call. The per-row `RefactorCircus\Showroom\Impex\Actions\ImportProductRow` step and its `ProductRowImportingActionEvent` / `ProductRowImportedActionEvent` pair are removed, so listeners for the per-row event stop receiving it. Listen to `ProductChunkUpsertingActionEvent` / `ProductChunkUpsertedActionEvent` (per chunk, in `RefactorCircus\Showroom\Domains\Transfer\Events`), or to `ProductsUpsertedActionEvent`, instead. Runs started before the upgrade that are still queued with `ImportProductRow` need to be started again. Run results gain `unchanged` beside `total`, `succeeded` and `failed`. Each failed row keeps its reason on its chunk's batch item, by its row in the source, and `showroom.impex.tries` now counts attempts per chunk.
- **Slugs migration and the unique index.** The new migration `2026_11_10_000001_add_slugs_to_showroom_products_and_owners` adds `slug` to `showroom_products` and `showroom_owners`, fills it in chunks of 1,000, then makes it required and unique. Re-running it after an interruption picks up where it stopped. Building the unique index locks the table while it runs. That takes seconds for a few thousand rows, but on MySQL, expect a lock of several minutes per million rows, plus the backfill itself. Run the migration in a maintenance window on large installs. The other new migrations are `2026_11_10_000002_create_showroom_external_ids_table`, `2026_11_10_000003_create_showroom_flag_tables` and `2026_11_11_000001_add_enabled_to_showroom_owners_table` (every existing owner stays enabled). Publish the migrations again to pick them up.
- **Scout index settings.** The search document gains `slug`, `owner_slugs`, `external_ids`, `flags` and `effective_enabled`. Add them to your engine's filterable attributes: `ScoutEngine::indexSettings()` lists every field Showroom filters or sorts on, in Meilisearch's shape. Then sync the settings (`php artisan scout:sync-index-settings`) and reindex (`php artisan showroom:search:reindex`) so existing documents carry the new fields.
- **A family no longer limits a product's attributes; it sets the completeness standard.** A simple product with a family may now hold values for any existing attribute, where values for attributes outside the family were refused with "is not in family" (`422`). Unknown attribute codes are still refused. This holds for the API, MCP tools, `CreateProductAction`, `UpdateProductAction`, `UpsertProductsAction` and imports. Nothing is hidden by the family any more: changing the family keeps every value visible. Completeness is unchanged: only the family's required attributes count. Product models and variant products keep their family variant's level rules, so an attribute outside the family is still refused there. `ProductModel::settableAttributes()` now returns `null` (any attribute) for every simple product. Clients that relied on the refusal to catch values sent to the wrong family must check this themselves.
- The default `showroom.products.identifier_pattern` accepts any SKU up to 191 characters, spaces and `/` included, where identifiers used to be letters, digits, dots, dashes and underscores. Set a stricter pattern to keep the old rule.

### Added

- **Catalog stats:** `GET /showroom/stats` (`showroom.stats.show`, `ShowCatalogStatsAction`, `CatalogStatsResource`): products per status and published, completeness per channel and locale (cached for `showroom.stats.cache_seconds`), the 5 products waiting longest for review with the queue's total, and the 8 newest versions with the product or product model each belongs to. It costs the same number of queries at any catalog size and needs `viewAny` on products. See [HTTP API](docs/09-api.md#catalog-stats).
- **Catalog search:** `GET /showroom/search` (`q`, `type`, `limit`; `showroom.search.index`, `SearchCatalogAction`, `CatalogSearchResultResource`) searches products, assets, categories, owners, families, attributes and attribute groups at once, as `{type, id, code, label, subtitle}` hits, only the types the caller may list (`403` when none).
- **Settings summary:** `GET /showroom/settings-summary` (`showroom.settings-summary.show`, `ShowSettingsSummaryAction`, `SettingsSummaryResource`): authorization, routes, MCP transports and pagination, cast from the config. It needs `viewAny` on products and has no MCP tool.
- The three live in the new read-only `Catalog` domain (`RefactorCircus\Showroom\Domains\Catalog`), with their starting and finished action events.
- **Ships its Atrium module:** Showroom's front end for Atrium v2 (catalog, structure and asset pages, the transfers page, overview widgets, search and the settings panel), Vue sources in `atrium/` built into the committed `dist/atrium/` and declared under `extra.atrium` in `composer.json`. It declares its Atrium integration (nav, widgets, settings panel, search source and screens) in a manifest, `atrium/src/integration.json`, shipped as `dist/atrium/integration.json` and named by `extra.atrium.integration`. JS only, with no Composer dependency on Atrium; `tests/Feature/AtriumModuleTest.php` fails on a stale build.
- **The Atrium module is built from Nuxt UI:** its pages, panels and widgets compose Nuxt UI 4 (`UTable`, `USelect`, `UCheckbox`, `UInputNumber`, `ULink`, `UPageHeader` through `AtriumPageHeader`, `UEmpty` through `AtriumState`) as Atrium's own components do, with no raw buttons, fields, tables or links; `atrium/test/nuxt-ui-guard.test.ts` enforces it.
- MCP tools `show-catalog-stats-tool` and `search-catalog-tool`, answering the same payloads with declared output schemas.
- **`openapi.json`:** the JSON API described as OpenAPI, exported by Scramble from the workbench (`composer openapi:export`; Scramble is a dev dependency only).
- **TypeScript client in `client/`:** `@refactor-circus/showroom-client` 2.0.0, `createShowroomClient({ baseUrl, headers?, fetch?, credentials? })` on openapi-fetch with types generated from `openapi.json`, `dist/` committed so it installs as a git dependency (`pnpm add "github:Refactor-Circus/Showroom#v2.0.0&path:client"`). `composer client:generate` regenerates both, and `tests/OpenApi/OpenApiTest.php` fails while either is stale.
- **SKU identifiers:** `showroom.products.identifier_pattern` sets the identifier rule. A pattern that doesn't compile throws, naming the key. Identifiers compare without regard to case or accents (`Support\KeyNormalizer`), as the database collation does.
- **Slugs** for products and owners: unique, URL-safe, at most 191 characters, set once on create from the identifier (products) or the default-locale label, else the code (owners), and never changed. In resources, MCP output, exports and the search document (`slug`, `owner_slugs`). `Support\Slugs` generates them, also in batches (`forMany()`).
- **Record lookup:** `showroom.lookup.products` and `showroom.lookup.owners` (`id` or `slug`), the per-call `by`, and `Support\RecordLookup` and the `Support\LookupKey` enum behind them.
- **External ids:** `external_ids`, a `{source: id}` map on products and owners. An id is unique per kind of record and source, and a record holds one id per source (a unique index on `(subject_type, subject_id, source)`). On update, only the sources sent change and `null` removes one. Each id keeps `synced_at`, set whenever a create, update or upsert sends it. Resources and MCP tools return it as the read-only `external_ids_synced_at` map. Listings filter by `external[{source}]={id}` on both search engines. The table follows Roster's organization links (`source`, `external_id`, `synced_at`). New `showroom.tables.external_ids`.
- **Flags:** commercial markers (`restricted`, `pricing_only`, …) with `ListFlagsAction`, `ShowFlagAction`, `CreateFlagAction`, `UpdateFlagAction` and `DeleteFlagAction`, `/showroom/flags` routes, five MCP tools, and `FlagPolicy` with an `assign` ability. Products and owners take `flags`, and return `flags` and `effective_flags` (their own plus their owner chain's). `flags[]=` filters products and owners on effective flags. Changing an owner's flags re-indexes every product beneath it. New `showroom.tables.flags`, `showroom.tables.flag_assignments` and `showroom.policies` entry. See [Flags](docs/14-flags.md).
- **Batch upsert:** `UpsertProductsAction` (`UpsertProductsData`: `records`, `mode`, `match` by identifier or an external-id source, `capture_changes`) writes a batch of product records. Unchanged records write nothing but one bulk `synced_at` stamp on their external ids per batch, new simple products are bulk-inserted, one index sync is queued per batch, and each refused record is reported in `UpsertProductsResult` by index, identifier and errors.
- **Batch owner upsert:** `UpsertOwnersAction` (`UpsertOwnersData`: `records`, `mode`, `match` by code or an external-id source) writes a batch of owner records. Unchanged records write nothing but one bulk `synced_at` stamp on their external ids per batch. Each other record is written in its own transaction with the single owner actions' rules and events, and may name a parent an earlier record created. The products beneath moved or re-flagged owners get one index sync per batch. Each refused record is reported in `UpsertOwnersResult` by index, code and errors. The batch fires `OwnersUpsertingActionEvent` and `OwnersUpsertedActionEvent`. See [Ownership](docs/06-ownership.md#batch-upsert).
- **Batch attribute option upsert:** `UpsertAttributeOptionsAction` (`UpsertAttributeOptionsData`: `records` of `{attribute, code, labels, sort_order}`, `mode`) writes a batch of select and multiselect options across attributes, matched by attribute and code. New options are inserted in bulk, changed ones saved one by one, and unchanged ones write nothing: an all-unchanged batch costs two queries at any size. Each record is validated with the single option actions' rules and fires their events; each refused record is reported in `UpsertAttributeOptionsResult` by index, attribute, code and errors. The batch fires `AttributeOptionsUpsertingActionEvent` and `AttributeOptionsUpsertedActionEvent`. The Impex flow `showroom:upsert-attribute-options` writes inline option records through it, a chunk at a time, firing `AttributeOptionChunkUpsertingActionEvent` and `AttributeOptionChunkUpsertedActionEvent` per chunk. See [Attributes](docs/02-attributes.md#batch-upsert).
- **Faster value checks for batches:** values with no locale and no scope, of the select, multiselect, text, textarea, number and boolean types, are checked directly when they are plainly valid; anything else, an invalid value included, still goes through the full rules, with the same error keys and messages. `UpsertProductsData::fromRecords($records, $options)` builds the batch input without copying every record through the validator, and `showroom:import-products` / `showroom:upsert-products` chunks use it. A 1,000-record page with 30 select values each runs several times faster and with about a third of the memory.
- **Select values check only the codes sent:** product and product model values are validated against the option codes they send, looked up in one query per write, or once per batch in `UpsertProductsAction` (`ValueValidator::prime()`), instead of loading every option of every attribute they name. Attributes with thousands of options now cost a batch the same as small ones; the error key and message for an unknown option are unchanged.
- **Owner `enabled`, cascading to products:** owners take `enabled` (default `true`) on create, update and batch upsert, over the API, MCP (`create-owner-tool`, `update-owner-tool`) and `CreateOwnerData` / `UpdateOwnerData`, and return it. A product is effectively enabled only when it and every owner of its chain (a variant's root model's owner and its ancestors) are enabled. Products return the read-only `effective_enabled` from list, show, create and update, the search document carries it, and `effective_enabled` filters listings on both engines (`?effective_enabled=1`, `list-products-tool`). Changing an owner's `enabled` re-indexes every product beneath it, as a flag change does. See [Ownership](docs/06-ownership.md#enabled).
- **Trusted flag assignment:** `Flags::trusted(Closure $callback)` runs a trusted system sync, such as a queued import or an ERP sync, with every flag assignment allowed, since no signed-in user is there to hold `assign`. The mode ends with the callback, even when it throws, and calls nest. Never use it while handling requests. See [Flags](docs/14-flags.md#trusted-system-syncs).
- **Webhook opt-out:** `capture_changes: false` on `UpsertProductsData`, and `--capture-changes=0` on `showroom:import-products` and `showroom:upsert-products`, keep a batch's writes out of product webhooks, through `ProductChangeCapture::suppress()`.
- An owner type may list its own code in `parent_types`, for `vendor → vendor` chains.

## [v0.1.0](https://github.com/Refactor-Circus/Showroom/commits/v0.1.0) - 2026-10-30

### Breaking

- Atrium is optional: `refactor-circus/atrium` moved from `require` to `require-dev` and `suggest`, and Keystone is the only Refactor Circus package Showroom requires. **Install Atrium explicitly to keep the dashboard:** `composer require refactor-circus/atrium`. Showroom conflicts with Atrium releases older than the screen extensions registry (`<0.1.0`). Without Atrium the Actions, the JSON API and the MCP server work as before, and no `atrium.` route is registered.
  
- Showroom no longer renders other packages' UI in its screens. The record pages and the product list lose their audit history, and the sidebar group loses its **Audit log** link. **Install refactor-circus/keen for History:** Keen adds its History section to Showroom's screens itself. The JSON history route (`showroom.history.index`) and `list-showroom-history-tool` are unchanged. The transfers page shows a run's flow as plain text; Impex adds the link to the run in the row's `row.actions` slot.
  
- Every view under `resources/views/ui` changed to lay out the screen extension slots. **Re-publish published views:** `php artisan vendor:publish --tag="showroom-views" --force`, then reapply your changes, or remove the published copies you no longer need.
  
- Screen controllers use Showroom's own `RefactorCircus\Showroom\Atrium\Http\Controllers\Concerns\AuthorizesScreens`, which makes the same check as Atrium's, so a guest refused on a Showroom screen or form action gets 401 instead of 403; signed-in users without the ability still get 403.
  
- Without Impex active at boot, `POST /showroom/imports` and `POST /showroom/exports` are not registered (404, where they answered 501), and `start-import-tool` and `start-export-tool` are not offered by the MCP server.
  
- Actions take their input as Data objects, not arrays. Each Action that took an array (`$data`, `$filters`, `$options`) now takes a `final readonly` `{Action}Data` from its domain's `Data` namespace (`RefactorCircus\Showroom\Domains\{Domain}\Data`), built on Keystone's `RefactorCircus\Keystone\Data\Data`: `CreateAttributeData`, `UpdateProductData`, `ListProductsData` and so on. Build one with `XData::from([...])`, which validates against the Data's `rules()` and throws a `ValidationException`, or with `new XData(...)` for values your code vouches for. Update Data leave out what they do not change (`Missing`). Product, product model and attribute values, associations and labels stay arrays keyed by code inside the Data. The `rules()` static methods moved from the Actions to their Data classes, and the starting action events that carried the input array (`ProductCreatingActionEvent::$data`, `ProductsListingActionEvent::$filters`, ...) now carry the Data, as do the finished events that carried input (`AssetAttachedActionEvent`, `AssetDetachedActionEvent`, `ProductRevertedActionEvent`, `ProductTransitionedActionEvent`). The Impex flows and steps in `RefactorCircus\Showroom\Impex` keep their names and array payloads.
  
- Lists of structured items inside the Data are lists of item Data (Keystone's `#[ListOf]`), with the same input shape and rules: `CreateFamilyData::$attributes` / `UpdateFamilyData::$attributes` hold `FamilyAttributeData` (`attribute`, `isRequired`, `sortOrder`, `requiredChannels`), `CreateFamilyVariantData::$levels` / `UpdateFamilyVariantData::$levels` hold `FamilyLevelData` (`axes`, `attributes`), and `ListProductsData::$filters` / `StartExportData::$filters` hold `Search\Data\Filter`; their `complete` is a `Search\Data\Complete`. Code building these Data with `new` passes the item Data. `Filter`, `Complete` and `Attribute\Data\ValueFilter` are Keystone Data with their own `rules()`, and their `fromArray()` is removed (use `from()`, `fromValidated()` or `new`), as is `ProductQuery::fromArray()`: `ListProductsData::query()` builds the engine's `ProductQuery`. Export runs store the same query as before, so stored runs replay.
  
- MCP list tools answer with their page under `meta` (`meta.next_cursor`, or `meta.current_page`, `meta.last_page` and `meta.total` for `list-products-tool`) instead of top-level `next_cursor`, `page`, `last_page` and `total` keys, and take `per_page` up to `showroom.pagination.max_per_page`. `start-import-tool` and `start-export-tool` answer with the run under `data`, like every other tool.
  
- Guests calling the JSON API while `showroom.authorization` is on get 401 instead of 403; signed-in users without the ability still get 403.
  
- Renamed Keystone to Showroom and moved to the Refactor Circus organisation: the package is now `refactor-circus/showroom` with the PHP namespace `RefactorCircus\Showroom` (it was `jayi/keystone` and `JayI\Keystone`). Everything named after the package follows: `ShowroomServiceProvider`, the `Showroom` facade, `config/showroom.php` and its `showroom.*` keys, `showroom.*` route names, the `showroom::` view and translation namespaces, `@showroomCan`, the `showroom` audit source, MCP server and tool names, and the `showroom_*` tables and morph aliases (`showroom_product`, `showroom_owner`, `showroom_product_model`). Existing databases need their `keystone_*` tables renamed and stored `keystone_*` morph types updated; republish the config as `config/showroom.php`. Update `composer.json` requirements and `use` statements. Old class names are not kept as aliases, so stored values written under them - polymorphic `*_type` columns, audit subjects, Pennant feature names - need updating to the new names.
  

### Changed

- Product lists (`ListProductsAction`: `GET /showroom/products`, `list-products-tool`, the dashboard) load the owner and categories of each product and the models above it, and product model lists (`ListProductModelsAction`) those of each model and its root, so a page costs the same number of queries however many records it holds. `ListProductsAction::eagerLoads()` names the set.
  
- Exports load each page's owners, categories, associations and (with `published`) published versions in a fixed number of queries (`ExportProductPages::eagerLoads()`, `Versions::publishedSnapshots()`, `ExportRecord::fromSnapshot()`). On the database engine they walk the products by identifier and id instead of by offset, never count them, and keep the last key in the resume cursor (`{"page", "count", "after"}`); runs that yielded with the older `{"page", "count"}` cursor resume from their page. `DatabaseEngine::keyset()` does the walk.
  
- A channel update queues product syncs only when its code, locales, currencies or category tree change; a label change alone no longer touches products (or their `changed_at`). Creating or changing a channel, a family's attributes, or moving an owner or category no longer lists the affected products inside the request's transaction: one queued `Jobs\QueueProductSyncs` job (after commit, on the `showroom.search.queue` connection and queue) lists them in chunks and queues their syncs. Deleting a category lists its products in chunks rather than all at once.
  
- Completeness is refreshed per batch: each family's required attributes are read once, and a batch's scores are replaced with one delete and chunked inserts inside a transaction.
  
- Search documents for Scout are built per batch (`ProductDocument::many()`): attribute types, and the owner and category chains, are read once for the batch instead of once per product.
  
- `PurgeAttributeValues` and `PurgeValueSlots` queue product syncs chunk by chunk instead of collecting every affected id first.
  
- An update to an approved product takes its version snapshot once instead of twice (`Versions::hasChanges()` and `Versions::record()` take an optional `$snapshot`).
  
- The dashboard's product status widget counts in one grouped query, and the completeness widget caches its figures for `showroom.atrium.widget_cache_seconds` (new, default 60; 0 turns caching off).
  
- New migration `2026_10_12_000001_add_showroom_performance_indexes`: indexes on the foreign keys PostgreSQL and SQLite leave unindexed (`products.owner_id`, `product_models.owner_id`, `product_models.family_variant_id`, `owners.owner_type_id`, `product_completeness.locale_id`, `product_unique_values.product_id`), on products' `created_at`, `updated_at` and `published_version`, and on the `path` of owners and categories in the form each driver's prefix `LIKE` can use (see the installation docs). Publish the migrations again to pick it up.
  
- The per-row import and per-page export step events (`ProductRowImporting`/`ProductRowImported`, `ProductPagesExporting`/`ProductPagesExported`) implement refactor-circus/keystone's `UnauditedActionEvent`, so Keen writes no audit entry per row or page; the product Actions a row runs, the export join and the feed delivery are still recorded.
  
- Every Action writes inside one database transaction, so a failure leaves nothing half-written and fires no finished event. Asset files follow the transaction: a stored upload is removed if the asset is rolled back (also by a surrounding transaction, such as the dashboard's upload-and-link), and the file a replacement or delete drops is removed only once the change commits. `JoinProductExport` removes an export's part files only once its asset is recorded.
  
- The Impex flow steps in `RefactorCircus\Showroom\Impex\Actions` dispatch a starting and a finished event like every Action: `ProductRowImportingActionEvent` / `ProductRowImportedActionEvent` (`ImportProductRow`), `ProductPagesExportingActionEvent` / `ProductPagesExportedActionEvent` (`ExportProductPages`, once per resume), `ProductExportJoiningActionEvent` / `ProductExportJoinedActionEvent` (`JoinProductExport`) and `FeedDeliveringActionEvent` / `FeedDeliveredActionEvent` (`DeliverFeed`), in `RefactorCircus\Showroom\Domains\Transfer\Events`.
  
- `Search\Models\SearchableProductModel`, the Scout stand-in, fires its lifecycle events like every other model (`SearchableProduct{Hook}Event` in `RefactorCircus\Showroom\Domains\Search\Events`).
  
- Every MCP tool declares an output schema, and every API resource describes its fields with `schema()`. Tools answer through the resources' `toStructuredResponse()`, so the MCP payload matches the HTTP one.
  
- `start-import-tool` and `start-export-tool` answer with Impex's `RunResource::toStructuredResponse()` and declare its `structuredSchema()`, so their output schema now lists the run's `status`, `trigger` and `close_policy` values; Showroom's hand-written `Domains\Transfer\Support\RunSchema` is removed.
  
- Missing records on Showroom's API routes answer `{"message": "Not found."}` rather than naming the model class.
  
- Showroom audits only while refactor-circus/keen is installed and the new `showroom.audit.enabled` config key is on (the default). Otherwise Keen records nothing of Showroom's, the history route answers 404 and `list-showroom-history-tool` is not offered; its audit-log labels are registered only while Showroom audits.
  

### Added

- `ProductIndex::deferring(callable)`: holds back the syncs queued while the callback runs and queues them together, one job per 500 products, for code that writes many products in one process. `ProductIndex::queueWithin(SyncScope, ?id)` and `productsWithin(SyncScope, ?id)` queue or list a scope's products (`Search\Enums\SyncScope`: `all`, `family`, `owner`, `category`).
  
- `showroom.tables`: every table Showroom creates can be renamed in the config before migrating (`RefactorCircus\Showroom\Support\Tables`). Migrations, models, validation rules, the database search engine, the dashboard's completeness widget and the webhook queries all read it; a published config that lists only some tables keeps the defaults for the rest. `AssetModel::LINKS` is removed - use `Tables::name('asset_links')`. The Scout index falls back to the products table's name when `showroom.search.scout.index` is unset.
  
- Every model has a policy in `showroom.policies`: `AssociationPolicy`, `VersionPolicy` and `CompletenessPolicy` follow the policy of the product or product model the record belongs to (`view` to read, `update` to change), and `SearchableProductPolicy` answers as the product policy does for the same row. `CompletenessModel` gains a `product()` relation.
  
- **Product webhooks** (`showroom.impex.webhooks`, off by default): published products as an Impex stream (`showroom.products`) that vendors subscribe to by category, owner, family, model or SKU, and by topic — `content`, `pricing`, `assets`, `resources`, `catalog` — in `thin`, `slice` or `full` format, narrowed to a channel and locales. Changes are pushed signed and batched, or pulled from a feed; unpublished, deleted and out-of-scope products reach vendors as removed; full exports start a new vendor off. Product changes are reported to Impex from `ProductIndex::queue()` (which now fires `RefactorCircus\Showroom\Domains\Search\Events\ProductsQueuedForSync`), deletions and asset links.
  
- Feeds can deliver through any Impex outbound channel with `deliver_through`, taking the channel's transport, signing and headers.
  
- `updated_since` on `GET /showroom/products`, `list-products-tool` and `ListProductsAction`, on every search engine. It filters on a new `changed_at` column (in the product resource too), set by `SyncProductIndex` whenever anything a product shows changes — inherited changes, refilings, associations and assets included — where `updated_at` moves only with the product's own row.
  
- `GET /showroom/products/{identifier}` sends an `ETag` and answers `304` to a matching `If-None-Match`.
  
- The package's section in Atrium's sidebar rail has its own icon (`cube`) and a fixed place in the rail.
  
- Every Showroom page in Atrium declares itself on Atrium's screen extensions registry (25 screens, `showroom.products` to `showroom.transfers`; see the README's "Screen extensions"), so other packages add tabs and sections to it with `Atrium::screens()`. List screens declare `header.actions`, `before`, `after` and `row.actions`, detail screens `header.actions`, `before`, `after` and `aside`. `permission()` extensions follow `showroom.authorization`; with it off, every one shows.
  

### Breaking

- The Elasticsearch engine and its `refactor-circus/stretch` dependency are removed, with the `showroom.search.elasticsearch` config. `showroom.search.engine` now defaults to `null`: Scout when `laravel/scout` is installed, the database otherwise. An application still naming `elasticsearch` gets an error pointing at a Scout driver or its own `SearchEngine`. Facets remain in the search contract for custom engines; the bundled engines return none.
  
- Showroom ships no stylesheet: `resources/css/atrium.css` and its registration with Atrium's style hook are removed. The screens use only Atrium's components and safelisted utilities (bare form controls in table cells, `description-list`, `progress`, `flash`), and `ui/partials/status.blade.php` is replaced by `<x-atrium::flash />`, which also shows the first validation error. Requires a refactor-circus/atrium with those components. Published views that include `showroom::ui.partials.status` must switch to `<x-atrium::flash />`.
  
- `ScreenAccess::allows()` now delegates to `RefactorCircus\Atrium\Support\ScreenAccess`, and `ShowroomPlugin` uses the base plugin's `featuresFromConfig()`, `key()` and `label()`.
  
- Showroom now stands on [refactor-circus/keystone](https://github.com/Refactor-Circus/Keystone), the runtime the Refactor Circus packages share, and its local copies are removed in favour of Keystone's classes:
  
  - `RefactorCircus\Showroom\Contracts\{ActionStartingEvent,ActionFinishedEvent,ModelLifecycleEvent}` → `RefactorCircus\Keystone\Contracts\*`. Listening to a Keystone contract now hears every package of the suite.
  - `RefactorCircus\Showroom\Support\Models\Concerns\DispatchesModelEvents` → `RefactorCircus\Keystone\Models\Concerns\DispatchesModelEvents`. A subclass of a Showroom model now fires the Showroom model's events.
  - `RefactorCircus\Showroom\Support\ServiceProvider` → `RefactorCircus\Keystone\Support\ServiceProvider`; `RefactorCircus\Showroom\Support\Authorizer` → `RefactorCircus\Keystone\Auth\Authorizer::for($package)`.
  - `RefactorCircus\Showroom\Http\Request` → `RefactorCircus\Keystone\Http\Requests\Request`; `RefactorCircus\Showroom\Mcp\Request` → `RefactorCircus\Keystone\Mcp\Requests\Request`, whose calls run inside the `mcp` surface; `RefactorCircus\Showroom\Mcp\Tool` → `RefactorCircus\Keystone\Mcp\Tool`.
  - `RefactorCircus\Showroom\Cortex\CortexIntegration` → `RefactorCircus\Keystone\Cortex\CortexIntegration::for($package)`, which also marks agent tool calls with the `cortex` surface.
  - `ShowroomServiceProvider` extends `PackageServiceProvider`, and `ShowroomServer` extends `RefactorCircus\Keystone\Mcp\Server`. `ShowroomException` is now an abstract `RefactorCircus\Keystone\Exceptions\PackageException` that still answers 409, and the bundled policy base extends Keystone's `Policy`. Config keys, route names and tool names are unchanged.
  
- The source is reorganised into domain modules under `src/Domains/{Domain}` (`RefactorCircus\Showroom\Domains\{Domain}`), each with its own service provider registered by `RefactorCircus\Showroom\Domains\DomainServiceProvider`: **Product**, **ProductModel**, **Attribute** (attributes, groups, options, values), **Family** (families and family variants), **Owner** (owners and owner types), **Category**, **Channel** (channels and locales), **Association**, **Asset**, **Workflow** (versions, completeness, transitions, revert), **Search** and **Transfer** (starting Impex imports and exports). Cross-domain code moved to `RefactorCircus\Showroom\Support`, and the Atrium screens to `RefactorCircus\Showroom\Atrium`. `ShowroomServiceProvider` keeps its name. Config keys, route names, MCP tool names, views, translations, publish tags and `@showroomCan` are unchanged. There are no aliases for the old class names.
  
- The Eloquent models are renamed to end in `Model`. Their old class names are kept as morph aliases, so any `*_type` value written under them still resolves; products, product models and owners keep writing their `showroom_product`, `showroom_product_model` and `showroom_owner` aliases, and the other models keep writing their old class names. Point published `showroom.policies` keys at the new names:
  
  - `RefactorCircus\Showroom\Models\Asset` → `RefactorCircus\Showroom\Domains\Asset\Models\AssetModel`
  - `RefactorCircus\Showroom\Models\Association` → `RefactorCircus\Showroom\Domains\Association\Models\AssociationModel`
  - `RefactorCircus\Showroom\Models\AssociationType` → `RefactorCircus\Showroom\Domains\Association\Models\AssociationTypeModel`
  - `RefactorCircus\Showroom\Models\Attribute` → `RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel`
  - `RefactorCircus\Showroom\Models\AttributeGroup` → `RefactorCircus\Showroom\Domains\Attribute\Models\AttributeGroupModel`
  - `RefactorCircus\Showroom\Models\AttributeOption` → `RefactorCircus\Showroom\Domains\Attribute\Models\AttributeOptionModel`
  - `RefactorCircus\Showroom\Models\Category` → `RefactorCircus\Showroom\Domains\Category\Models\CategoryModel`
  - `RefactorCircus\Showroom\Models\Channel` → `RefactorCircus\Showroom\Domains\Channel\Models\ChannelModel`
  - `RefactorCircus\Showroom\Models\Completeness` → `RefactorCircus\Showroom\Domains\Workflow\Models\CompletenessModel`
  - `RefactorCircus\Showroom\Models\Family` → `RefactorCircus\Showroom\Domains\Family\Models\FamilyModel`
  - `RefactorCircus\Showroom\Models\FamilyVariant` → `RefactorCircus\Showroom\Domains\Family\Models\FamilyVariantModel`
  - `RefactorCircus\Showroom\Models\Locale` → `RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel`
  - `RefactorCircus\Showroom\Models\Owner` → `RefactorCircus\Showroom\Domains\Owner\Models\OwnerModel`
  - `RefactorCircus\Showroom\Models\OwnerType` → `RefactorCircus\Showroom\Domains\Owner\Models\OwnerTypeModel`
  - `RefactorCircus\Showroom\Models\Product` → `RefactorCircus\Showroom\Domains\Product\Models\ProductModel`
  - `RefactorCircus\Showroom\Models\ProductModel` → `RefactorCircus\Showroom\Domains\ProductModel\Models\ProductModelModel`
  - `RefactorCircus\Showroom\Models\Version` → `RefactorCircus\Showroom\Domains\Workflow\Models\VersionModel`
  
- Relations now name their foreign and pivot keys, which Eloquent used to guess from the old class names; factories' `for()` needs the relationship name where it guessed it from a class (`AttributeOptionModel::factory()->for($attribute, 'attribute')`).
  
- `ShowroomSupportFeature` moved to `RefactorCircus\Showroom\Atrium\Features` and keeps its stored Pennant name, `RefactorCircus\Showroom\Features\ShowroomSupportFeature`, through Pennant's `#[Name]` attribute.
  
- `routes/showroom.php` is replaced by a `routes.php` per domain, loaded inside the same `showroom.` group; the routes, their names and middleware are unchanged.
  
- Model events (formerly `Events\Model`) and action events (formerly `Events\Action`) now live in their domain's `Events` namespace, keeping their class names. Model events are found from the model's domain and its name less the `Model` suffix.
  
- Unchanged, because Impex runs and queued payloads store their class names: `RefactorCircus\Showroom\Impex\*` (flows, sources, actions) and `RefactorCircus\Showroom\Jobs\*`.
  
- Actions, HTTP requests, MCP tools and MCP requests keep their class names and move to their domain:
  
  - `RefactorCircus\Showroom\Domains\Asset\Actions`: every Action for the domain (7 classes)
  - `RefactorCircus\Showroom\Domains\Association\Actions`: every Action for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Attribute\Actions`: every Action for the domain (14 classes)
  - `RefactorCircus\Showroom\Domains\Category\Actions`: every Action for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Channel\Actions`: every Action for the domain (10 classes)
  - `RefactorCircus\Showroom\Domains\Family\Actions`: every Action for the domain (10 classes)
  - `RefactorCircus\Showroom\Domains\Owner\Actions`: every Action for the domain (10 classes)
  - `RefactorCircus\Showroom\Domains\Product\Actions`: every Action for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\ProductModel\Actions`: every Action for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Workflow\Actions`: every Action for the domain (4 classes)
  - `RefactorCircus\Showroom\Domains\Transfer\Actions`: every Action for the domain (2 classes)
  - `RefactorCircus\Showroom\Domains\Asset\Http\Requests`: every HTTP request for the domain (8 classes)
  - `RefactorCircus\Showroom\Domains\Association\Http\Requests`: every HTTP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Attribute\Http\Requests`: every HTTP request for the domain (17 classes)
  - `RefactorCircus\Showroom\Domains\Category\Http\Requests`: every HTTP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Channel\Http\Requests`: every HTTP request for the domain (12 classes)
  - `RefactorCircus\Showroom\Domains\Family\Http\Requests`: every HTTP request for the domain (12 classes)
  - `RefactorCircus\Showroom\Domains\Owner\Http\Requests`: every HTTP request for the domain (12 classes)
  - `RefactorCircus\Showroom\Domains\ProductModel\Http\Requests`: every HTTP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Product\Http\Requests`: every HTTP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Workflow\Http\Requests`: every HTTP request for the domain (4 classes)
  - `RefactorCircus\Showroom\Domains\Transfer\Http\Requests`: every HTTP request for the domain (2 classes)
  - `RefactorCircus\Showroom\Domains\Asset\Mcp\Requests`: every MCP request for the domain (8 classes)
  - `RefactorCircus\Showroom\Domains\Association\Mcp\Requests`: every MCP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Attribute\Mcp\Requests`: every MCP request for the domain (17 classes)
  - `RefactorCircus\Showroom\Domains\Category\Mcp\Requests`: every MCP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Channel\Mcp\Requests`: every MCP request for the domain (12 classes)
  - `RefactorCircus\Showroom\Domains\Family\Mcp\Requests`: every MCP request for the domain (12 classes)
  - `RefactorCircus\Showroom\Domains\Owner\Mcp\Requests`: every MCP request for the domain (12 classes)
  - `RefactorCircus\Showroom\Domains\Product\Mcp\Requests`: every MCP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\ProductModel\Mcp\Requests`: every MCP request for the domain (6 classes)
  - `RefactorCircus\Showroom\Domains\Workflow\Mcp\Requests`: every MCP request for the domain (4 classes)
  - `RefactorCircus\Showroom\Domains\Transfer\Mcp\Requests`: every MCP request for the domain (2 classes)
  - `RefactorCircus\Showroom\Domains\Asset\Mcp\Tools`: every MCP tool for the domain (7 classes)
  - `RefactorCircus\Showroom\Domains\Association\Mcp\Tools`: every MCP tool for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Attribute\Mcp\Tools`: every MCP tool for the domain (14 classes)
  - `RefactorCircus\Showroom\Domains\Category\Mcp\Tools`: every MCP tool for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Channel\Mcp\Tools`: every MCP tool for the domain (10 classes)
  - `RefactorCircus\Showroom\Domains\Family\Mcp\Tools`: every MCP tool for the domain (10 classes)
  - `RefactorCircus\Showroom\Domains\Owner\Mcp\Tools`: every MCP tool for the domain (10 classes)
  - `RefactorCircus\Showroom\Domains\ProductModel\Mcp\Tools`: every MCP tool for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Product\Mcp\Tools`: every MCP tool for the domain (5 classes)
  - `RefactorCircus\Showroom\Domains\Workflow\Mcp\Tools`: every MCP tool for the domain (4 classes)
  - `RefactorCircus\Showroom\Domains\Transfer\Mcp\Tools`: every MCP tool for the domain (2 classes)
  - `RefactorCircus\Showroom\Domains\Asset\Events`: every model and action event for the domain (24 classes)
  - `RefactorCircus\Showroom\Domains\Association\Events`: every model and action event for the domain (30 classes)
  - `RefactorCircus\Showroom\Domains\Attribute\Events`: every model and action event for the domain (58 classes)
  - `RefactorCircus\Showroom\Domains\Category\Events`: every model and action event for the domain (20 classes)
  - `RefactorCircus\Showroom\Domains\Channel\Events`: every model and action event for the domain (40 classes)
  - `RefactorCircus\Showroom\Domains\Transfer\Events`: every model and action event for the domain (4 classes)
  - `RefactorCircus\Showroom\Domains\Family\Events`: every model and action event for the domain (40 classes)
  - `RefactorCircus\Showroom\Domains\Owner\Events`: every model and action event for the domain (40 classes)
  - `RefactorCircus\Showroom\Domains\Product\Events`: every model and action event for the domain (20 classes)
  - `RefactorCircus\Showroom\Domains\ProductModel\Events`: every model and action event for the domain (20 classes)
  - `RefactorCircus\Showroom\Domains\Workflow\Events`: every model and action event for the domain (28 classes)
  
- Every other moved class, by its new namespace (old names relative to `RefactorCircus\Showroom`):
  
  - `RefactorCircus\Showroom\Support`: `Access\Authorizer`
  - `RefactorCircus\Showroom\Domains\Category\Concerns`: `Actions\Concerns\AssignsCategories`
  - `RefactorCircus\Showroom\Domains\Owner\Concerns`: `Actions\Concerns\AssignsOwners`, `Actions\Concerns\PlacesOwners`, `Actions\Concerns\WritesOwnerTypes`
  - `RefactorCircus\Showroom\Support\Concerns`: `Actions\Concerns\MovesInTree`
  - `RefactorCircus\Showroom\Domains\Asset\Concerns`: `Actions\Concerns\StoresAssetFiles`, `Models\Concerns\HasAssets`
  - `RefactorCircus\Showroom\Domains\Channel\Concerns`: `Actions\Concerns\WritesChannels`
  - `RefactorCircus\Showroom\Domains\Family\Concerns`: `Actions\Concerns\WritesFamilyAttributes`, `Actions\Concerns\WritesFamilyVariantLevels`
  - `RefactorCircus\Showroom\Domains\Product\Concerns`: `Actions\Concerns\WritesProducts`
  - `RefactorCircus\Showroom\Domains\Attribute\Concerns`: `Actions\Concerns\WritesValues`, `Models\Concerns\HasValues`
  - `RefactorCircus\Showroom\Domains\Association\Services`: `Associations\Associations`
  - `RefactorCircus\Showroom\Domains\Search\Console\Commands`: `Console\Commands\ReindexProductsCommand`
  - `RefactorCircus\Showroom\Domains\Search\Contracts`: `Contracts\SearchEngine`
  - `RefactorCircus\Showroom\Domains\Attribute\Enums`: `Enums\AttributeType`
  - `RefactorCircus\Showroom\Domains\Product\Enums`: `Enums\ProductStatus`
  - `RefactorCircus\Showroom\Domains\Workflow\Enums`: `Enums\Transition`
  - `RefactorCircus\Showroom\Domains\Attribute\Exceptions`: `Exceptions\AttributeGroupNotEmptyException`, `Exceptions\AttributeHasNoOptionsException`, `Exceptions\AttributeLabelsFamiliesException`
  - `RefactorCircus\Showroom\Domains\Transfer\Exceptions`: `Exceptions\ImpexMissingException`
  - `RefactorCircus\Showroom\Domains\Workflow\Exceptions`: `Exceptions\InvalidTransitionException`
  - `RefactorCircus\Showroom\Domains\Search\Exceptions`: `Exceptions\UnsupportedSearchException`
  - `RefactorCircus\Showroom\Atrium\Features`: `Features\ShowroomSupportFeature`
  - `RefactorCircus\Showroom\Domains\Asset\Http\Controllers`: `Http\Controllers\AssetController`
  - `RefactorCircus\Showroom\Domains\Association\Http\Controllers`: `Http\Controllers\AssociationTypeController`
  - `RefactorCircus\Showroom\Domains\Attribute\Http\Controllers`: `Http\Controllers\AttributeController`, `Http\Controllers\AttributeGroupController`, `Http\Controllers\AttributeOptionController`
  - `RefactorCircus\Showroom\Domains\Category\Http\Controllers`: `Http\Controllers\CategoryController`
  - `RefactorCircus\Showroom\Domains\Channel\Http\Controllers`: `Http\Controllers\ChannelController`, `Http\Controllers\LocaleController`
  - `RefactorCircus\Showroom\Domains\Family\Http\Controllers`: `Http\Controllers\FamilyController`, `Http\Controllers\FamilyVariantController`
  - `RefactorCircus\Showroom\Domains\Transfer\Http\Controllers`: `Http\Controllers\ImpexController`
  - `RefactorCircus\Showroom\Domains\Owner\Http\Controllers`: `Http\Controllers\OwnerController`, `Http\Controllers\OwnerTypeController`
  - `RefactorCircus\Showroom\Domains\Product\Http\Controllers`: `Http\Controllers\ProductController`
  - `RefactorCircus\Showroom\Domains\ProductModel\Http\Controllers`: `Http\Controllers\ProductModelController`
  - `RefactorCircus\Showroom\Domains\Workflow\Http\Controllers`: `Http\Controllers\ProductWorkflowController`
  - `RefactorCircus\Showroom\Domains\Asset\Resources`: `Http\Resources\AssetResource`, `Http\Resources\LinkedAssets`
  - `RefactorCircus\Showroom\Domains\Association\Resources`: `Http\Resources\AssociationTypeResource`
  - `RefactorCircus\Showroom\Domains\Attribute\Resources`: `Http\Resources\AttributeGroupResource`, `Http\Resources\AttributeOptionResource`, `Http\Resources\AttributeResource`
  - `RefactorCircus\Showroom\Domains\Category\Resources`: `Http\Resources\CategoryResource`
  - `RefactorCircus\Showroom\Domains\Channel\Resources`: `Http\Resources\ChannelResource`, `Http\Resources\LocaleResource`
  - `RefactorCircus\Showroom\Domains\Family\Resources`: `Http\Resources\FamilyAttributeResource`, `Http\Resources\FamilyResource`, `Http\Resources\FamilyVariantResource`
  - `RefactorCircus\Showroom\Domains\Owner\Resources`: `Http\Resources\OwnerResource`, `Http\Resources\OwnerTypeResource`
  - `RefactorCircus\Showroom\Domains\ProductModel\Resources`: `Http\Resources\ProductModelResource`
  - `RefactorCircus\Showroom\Domains\Product\Resources`: `Http\Resources\ProductResource`
  - `RefactorCircus\Showroom\Domains\Workflow\Resources`: `Http\Resources\VersionResource`, `Http\Resources\VersionSummaryResource`
  - `RefactorCircus\Showroom\Atrium\Http\Controllers`: `Http\Ui\AssetUiController`, `Http\Ui\AssociationUiController`, `Http\Ui\AttributeGroupUiController`, `Http\Ui\AttributeUiController`, `Http\Ui\CategoryUiController`, `Http\Ui\ChannelUiController`, `Http\Ui\FamilyUiController`, `Http\Ui\FamilyVariantUiController`, `Http\Ui\OwnerTypeUiController`, `Http\Ui\OwnerUiController`, `Http\Ui\ProductModelUiController`, `Http\Ui\ProductUiController`, `Http\Ui\TransferUiController`
  - `RefactorCircus\Showroom\Atrium\Support`: `Http\Ui\CategoryCodes`, `Http\Ui\EditingSlot`, `Http\Ui\Labels`, `Http\Ui\ValueForm`
  - `RefactorCircus\Showroom\Atrium\Http\Controllers\Concerns`: `Http\Ui\Concerns\AuthorizesScreens`
  - `RefactorCircus\Showroom\Atrium`: `Http\Ui\ScreenAccess`
  - `RefactorCircus\Showroom\Domains\Asset\Services`: `Media\AssetLinks`, `Media\AssetStorage`
  - `RefactorCircus\Showroom\Domains\Asset\Data`: `Media\StoredFile`
  - `RefactorCircus\Showroom\Support\Models\Concerns`: `Models\Concerns\DispatchesModelEvents`, `Models\Concerns\HasLabels`, `Models\Concerns\HasPath`
  - `RefactorCircus\Showroom\Domains\Association\Concerns`: `Models\Concerns\HasAssociations`
  - `RefactorCircus\Showroom\Domains\Asset\Policies`: `Policies\AssetPolicy`
  - `RefactorCircus\Showroom\Domains\Association\Policies`: `Policies\AssociationTypePolicy`
  - `RefactorCircus\Showroom\Domains\Attribute\Policies`: `Policies\AttributeGroupPolicy`, `Policies\AttributeOptionPolicy`, `Policies\AttributePolicy`
  - `RefactorCircus\Showroom\Domains\Category\Policies`: `Policies\CategoryPolicy`
  - `RefactorCircus\Showroom\Domains\Channel\Policies`: `Policies\ChannelPolicy`, `Policies\LocalePolicy`
  - `RefactorCircus\Showroom\Domains\Family\Policies`: `Policies\FamilyPolicy`, `Policies\FamilyVariantPolicy`
  - `RefactorCircus\Showroom\Domains\Owner\Policies`: `Policies\OwnerPolicy`, `Policies\OwnerTypePolicy`
  - `RefactorCircus\Showroom\Support\Policies`: `Policies\Policy`
  - `RefactorCircus\Showroom\Domains\ProductModel\Policies`: `Policies\ProductModelPolicy`
  - `RefactorCircus\Showroom\Domains\Product\Policies`: `Policies\ProductPolicy`
  - `RefactorCircus\Showroom\Domains\Search\Data`: `Search\Complete`, `Search\Filter`, `Search\ProductQuery`, `Search\SearchResults`
  - `RefactorCircus\Showroom\Domains\Search\Services`: `Search\Engines\DatabaseEngine`, `Search\Engines\ElasticsearchEngine`, `Search\Engines\ScoutEngine`, `Search\ProductDocument`, `Search\ProductIndex`
  - `RefactorCircus\Showroom\Domains\Search\Support`: `Search\Engines\SqlFragment`, `Search\ProductPage`
  - `RefactorCircus\Showroom\Domains\Search\Models`: `Search\Scout\SearchableProduct` (as `SearchableProductModel`)
  - `RefactorCircus\Showroom\Domains\Attribute\Services`: `Values\UniqueValues`, `Values\ValueValidator`, `Values\Values`
  - `RefactorCircus\Showroom\Domains\Attribute\Data`: `Values\ValueFilter`
  - `RefactorCircus\Showroom\Domains\Workflow\Services`: `Workflow\CompletenessCalculator`, `Workflow\Versions`
  

### Fixed

- Every class the Atrium screens use exists in Atrium's stylesheet, so all of them take effect.

### Added

- With refactor-circus/keen, the product, product model, family, attribute, category, owner, asset and channel pages show the record's audit history, and the product list shows Showroom's (`<x-atrium::audit-trail>`). Product versions and revert stay.
- Audit labels (`RefactorCircus\Keystone\Audit\AuditHooks`): records with localized labels are named by the current locale's label (else the code), associations by their type and both ends, and versions by what they version and their number.
- `GET /showroom/history` (`showroom.history.index`) and the `list-showroom-history-tool` MCP tool list Showroom's audit history, newest first, when [refactor-circus/keen](https://github.com/Refactor-Circus/Keen) is installed. Without it, both answer that no audit log is installed (`404` over HTTP).
- Catalog foundation: Actions shared by the HTTP API, MCP server and Atrium dashboard, with starting/finished action events and per-hook model events.
- Attribute groups, typed attributes (text, textarea, number, decimal, boolean, date, select, multiselect, price, metric) and attribute options.
- JSON API under `/showroom`, MCP tools behind ToolSearch, optional Cortex registration, and Atrium catalog pages, settings and search.
- Config-driven authorization and swappable policies.
- Families (attribute sets): attribute membership with required flags and order, and a text label attribute. Deleting an attribute that labels a family is refused.
- Products with typed, localizable and scopable values stored as JSON, validated per attribute type and settings; unique attributes enforced by a database index.
- Family variants (one or two levels of axes), product models and variant products with value inheritance and distinct axis combinations.
- Pluggable product search: database (default), Elasticsearch via `refactor-circus/stretch`, or any Laravel Scout engine; queued index syncing and `showroom:search:reindex`.
- Deleting an attribute or option purges its stored values in a queued job.
- Atrium dashboard widgets: products by status, completeness per channel and locale, review queue and recent changes.
- Import, export and feeds with `refactor-circus/impex` (optional): `showroom:import-products` (CSV/JSONL, create/update/upsert, per-row failures), `showroom:upsert-products` for ERP pushes through inbound channels, resumable `showroom:export-products` of any search (working or published versions), per-channel `showroom:feed:{name}` flows with ledgered HTTP delivery; start endpoints, MCP tools and an Atrium page.
- Completeness per channel and locale (with per-channel requirements), stored and searchable; workflow statuses and transitions with snapshot publishing; versioning with authors, changes, history and revert.
- Associations: runtime association types (plain, two-way with automatic mirroring, quantified for bundles and kits); associations on products and product models, inherited by variants; cleanup on delete.
- Channels and locales: locales and channels (locales, currencies, category tree); localizable and scopable values enforced against them, including a channel's own locales and currencies; `scope` and `locales` on product reads; purging a deleted locale's or channel's values; dashboard editing of every value slot.
- Media: assets on any filesystem disk (streamed; S3/Vapor-ready), added by upload, disk path or URL with size and type limits; linked to products, product models and owners under roles, inherited by variants; temporary URLs for private disks.
- Taxonomy: independent category trees with moves, products and product models filed in categories (inherited by variants), product search by category branch.
- Dynamic hierarchical ownership: runtime owner types with parent, root and product rules; owner chains of any depth with moves; products and root product models assigned to owners; product search by owner subtree.

### Changed

- Requires PHP 8.5 (`php: ^8.5`); CI runs on PHP 8.5 only. Dependency floors raised to the current releases: laravel/framework ^13.35, orchestra/testbench ^11.3, pestphp/pest ^5.3.1, larastan/larastan ^3.13 and laravel/scout ^11.9.
- Atrium screens follow Atrium's screen conventions: every action is an icon button (tabs and back links too), product, enabled, live and import/export statuses are status dots coloured by `RefactorCircus\Showroom\Atrium\Badges` (`info` only for in review and pending or waiting runs), and every navigation item has an icon. `ProductStatus::badge()` now answers from `Badges`: in review is `info` and draft `primary`.
- Atrium screens now authorize every page and action against `showroom.policies`, asked exactly as the JSON API and MCP tools ask, and show each navigation item, button, form and card only when its action would be allowed (`ScreenAccess`, `@showroomCan`). Widgets and search are gated the same way. With `showroom.authorization` on (the default) a guest sees nothing; turn it off for an open operator dashboard.
- Requires refactor-circus/atrium with icon buttons and status dots (f5eb488 or later).

### Added

- `ShowroomSupportFeature` (with refactor-circus/pennantplus): switches Showroom in Atrium on and off as a whole through Pennant; `showroom.atrium.features` names the features checked, skipping classes that are not installed.

### Removed

- Skeleton placeholder config, route, migration, view, command, translation and public assets tag.
