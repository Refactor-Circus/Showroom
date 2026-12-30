---
name: showroom-development
description: >
  Install and use the Showroom PIM package (refactor-circus/showroom) in Laravel applications: define attribute groups, typed
  attributes, options, families, family variants, product models, products, owners, categories, assets, locales, channels and associations through Actions; run the review and publishing workflow and read version history, import, export and syndicate products through Impex flows, the JSON API under /showroom, or MCP tools; read catalog stats,
  cross-record search and the settings summary; call the API from TypeScript with the generated client; configure authorization,
  policies, MCP transports and Cortex.
license: MIT
metadata:
  author: Jay Fletcher
---

# Showroom

Use this skill when a Laravel application needs product information management (PIM) with Showroom: managing the attributes products are described with, over PHP, HTTP or MCP.

Showroom is a JSON API and MCP package: its PHP ships no screens, views or Blade components. A front end calls the JSON API, typed by the committed `openapi.json` and the `@refactor-circus/showroom-client` TypeScript client. Showroom's own Atrium module (JS only, sources in `atrium/`, built into the committed `dist/atrium/` and declared in `composer.json` under `extra.atrium`) is the suite admin panel's front end for it; rebuild it with `pnpm build` in `atrium/` after changing it.

## Primary Goal

- apply `refactor-circus/showroom`'s public API — Actions, HTTP routes, MCP tools, config and events — in the smallest correct way

## Workflow

### 1. Install and migrate

```bash
composer require refactor-circus/showroom
php artisan vendor:publish --tag="showroom-migrations"
php artisan vendor:publish --tag="impex-migrations"
php artisan migrate
php artisan vendor:publish --tag="showroom-config"   # when changing config
```

Showroom 5 requires `refactor-circus/keystone` and `refactor-circus/keen` (`^4.0`) and `refactor-circus/impex` (`^5.0`); Composer installs them and their providers are discovered. `php artisan migrate` creates Keen's tables, and Impex's once `impex-migrations` is published. Keen is a dependency that records every Showroom change in its audit log and serves Showroom's history; `showroom.audit.enabled` `false` keeps Showroom out of the audit log. Impex is a dependency that runs imports, exports, feeds and product webhooks; `showroom.transfers.enabled` `false` switches them off.

### 2. Secure the surfaces

- `showroom.routes.middleware` defaults to `['api', 'auth:api']` (Laravel Passport, a dependency since v2.1.0): run `php artisan passport:install`, give the `api` guard the `passport` driver in `config/auth.php` and add `HasApiTokens` to the user model. To keep another guard, replace `auth:api` (for example `['api', 'auth:sanctum']`). The value must be a list of strings: anything else, a single string such as `'api'` included, falls back to `['api', 'auth:api']`. `showroom.mcp.web.middleware` defaults to the same.
- `showroom.authorization.enabled` is `true` by default (`SHOWROOM_AUTHORIZATION_ENABLED`; a v2.0 plain bool `authorization` is still read): API and MCP calls need an authenticated user and pass the policies in `showroom.policies`. The bundled policies ask Showroom's named abilities `showroom.{resource}.{action}` (`view` for `viewAny`/`view`, then `create`, `update`, `delete`; plus `showroom.products.review`, `.publish`, `.import`, `.export`, `showroom.flags.assign`, `showroom.settings.view`, `showroom.history.view`), declared in Keystone's `Abilities` by `ShowroomAbilities` and answered by a role store (Guardian) or, without one, the host Gate. Default roles: `admin` gets all, `member` the catalog `view` abilities. Map a model to an app policy to decide differently. Every model has one; associations, versions and completeness scores follow the product (or product model) they belong to. Off, every signed-in caller passes every ability check; the route middleware still authenticates. In tests, grant abilities with Keystone's `FakePermissions::install()->grant($user, 'showroom.products.view')`.
- Table names come from `showroom.tables` (`RefactorCircus\Showroom\Support\Tables::name('products')`); rename them before migrating, and never write `showroom_*` table names in app queries.
- `showroom.routes.enabled` and `showroom.mcp.web.enabled` are on by default (`SHOWROOM_ROUTES_ENABLED`, `SHOWROOM_MCP_WEB_ENABLED`), both behind `auth:api`; keep an authentication middleware on them. `showroom.mcp.local.enabled` (`php artisan mcp:start showroom`) is on only when `APP_ENV=local` (`SHOWROOM_MCP_LOCAL_ENABLED`). Every switch is cast with a hard default when read.

### 3. Manage the catalog through Actions

Call Actions from each domain's `Actions` namespace (`RefactorCircus\Showroom\Domains\{Domain}\Actions`, such as `RefactorCircus\Showroom\Domains\Attribute\Actions\CreateAttributeAction`) with `app(...)->execute(...)`. Actions that take input take a `final readonly` Data object from the domain's `Data` namespace (`CreateAttributeAction` takes `RefactorCircus\Showroom\Domains\Attribute\Data\CreateAttributeData`), never an array. `XData::from([...])` validates against the Data's static `rules()` (its input contract) and throws a `ValidationException`; `new XData(...)` is for values your code vouches for; update Data leave out what they do not change (`Missing`). Product, product model and attribute values, associations and labels stay arrays keyed by code inside the Data. Lists of structured items are lists of item Data: a family's `attributes` holds `FamilyAttributeData`, a family variant's `levels` `FamilyLevelData`, and product search and export `filters` hold `RefactorCircus\Showroom\Domains\Search\Data\Filter` (with `complete` a `Search\Data\Complete`); `from([...])` builds them from the same array input, and `new` takes the item Data. List Data page by `cursor` (product search by `page`) up to `showroom.pagination.max_per_page`.

- Groups: `List/Show/Create/Update/DeleteAttributeGroupAction`
- Attributes: `List/Show/Create/Update/DeleteAttributeAction`
- Options: `ListAttributeOptionsAction`, `Create/Update/DeleteAttributeOptionAction`
- Families: `ListFamiliesAction`, `ShowFamilyAction`, `Create/Update/DeleteFamilyAction`
- Variants: `List/Show/Create/Update/DeleteFamilyVariantAction`, `List/Show/Create/Update/DeleteProductModelAction`
- Products: `ListProductsAction` (search), `Show/Create/Update/DeleteProductAction`
- Ownership: `List/Show/Create/Update/DeleteOwnerTypeAction`, `List/Show/Create/Update/DeleteOwnerAction`
- Taxonomy: `List/Show/Create/Update/DeleteCategoryAction`
- Media: `List/Show/Create/Update/DeleteAssetAction`, `AttachAssetAction`, `DetachAssetAction`
- Channels: `List/Show/Create/Update/DeleteLocaleAction`, `List/Show/Create/Update/DeleteChannelAction`
- Associations: `List/Show/Create/Update/DeleteAssociationTypeAction`; associations go through the product and product model Actions
- Workflow: `TransitionProductAction`, `ListProductVersionsAction`, `ShowProductVersionAction`, `RevertProductAction`
- Import/export (through Impex, while `showroom.transfers.enabled` is on): `StartImportAction`, `StartExportAction` — both return the Impex `Run`, and throw `TransfersDisabledException` (501) while transfers are off
- Catalog (read-only views across the other domains, `RefactorCircus\Showroom\Domains\Catalog\Actions`): `ShowCatalogStatsAction` (returns `CatalogStats`), `SearchCatalogAction` (`SearchCatalogData` `q`, `type`, `limit`, plus the user whose `viewAny` decides the types searched), `ShowSettingsSummaryAction`

### 4. Or use the HTTP API / MCP tools

- HTTP: `/showroom/attribute-groups`, `/showroom/attributes`, `/showroom/attributes/{code}/options`, `/showroom/families`, `/showroom/family-variants`, `/showroom/product-models`, `/showroom/products`, `/showroom/owner-types`, `/showroom/owners`, `/showroom/categories`, `/showroom/assets`, `/showroom/locales`, `/showroom/channels`, `/showroom/association-types`, `POST /showroom/imports`, `POST /showroom/exports` — records addressed by code, cursor pagination (`cursor`, `per_page`).
- Catalog: `GET /showroom/stats` (status counts and published, completeness per channel and locale cached for `showroom.stats.cache_seconds`, the review queue, the 8 newest versions), `GET /showroom/search?q=&type=&limit=` (`{type, id, code, label, subtitle}` hits across products, assets, categories, owners, families, attributes and attribute groups, only types the caller may `viewAny`; `403` when none), `GET /showroom/settings-summary` (authorization, routes, MCP transports, pagination). Stats need `viewAny` on products, the summary `showroom.settings.view`. MCP: `show-catalog-stats-tool`, `search-catalog-tool`.
- Import and export runs belong to Impex: list them through Impex's runs API filtered by `flow`, start them with `POST /showroom/imports` and `POST /showroom/exports`. Showroom has no transfers-list endpoint.
- MCP: tools such as `create-attribute-tool` behind `search_tools` / `execute_tools`; catalog in `RefactorCircus\Showroom\Mcp\ShowroomServer::TOOLS`.
- History, which Showroom serves through Keen (a dependency) while `showroom.audit.enabled` is on: `GET /showroom/history` (route `showroom.history.index`, behind `showroom.routes.middleware`, registered with `Keen::historyRoutes('showroom')`) and `list-showroom-history-tool`, which `ShowroomServer::createContext()` adds with `Keen::historyTools('showroom')` (it is not in `ShowroomServer::TOOLS`). Each surface has its flag: `showroom.keen.history.routes` / `showroom.keen.history.mcp` (`SHOWROOM_KEEN_HISTORY_ROUTES`, `SHOWROOM_KEEN_HISTORY_MCP`, both on by default; only the boolean `true` serves). Reading it needs `showroom.history.view` and `view` on the record asked about. With `showroom.audit.enabled` `false` the route answers 404 and the tool is not offered.
- Cortex (optional): when `refactor-circus/cortex` is installed, Cortex offers Showroom's server and tools itself; nothing to register. `showroom.cortex.enabled`, `showroom.cortex.server` and `showroom.cortex.tools` still apply.
- MCP tools answer with the API resources under `data` and declare output schemas; lists carry their page under `meta` (`meta.next_cursor`, or `meta.total`/`meta.last_page` for `list-products-tool`).

### 5. Call the API from TypeScript

- `openapi.json` (package root) describes every default route; `client/` is `@refactor-circus/showroom-client`, installed as a git dependency at a release tag (`pnpm add "github:Refactor-Circus/Showroom#v2.1.0&path:client"`; npm cannot install a subfolder). `createShowroomClient({ baseUrl, headers?, fetch?, credentials? })` returns openapi-fetch's typed `Client<paths>`: `showroom.GET('/search', { params: { query: { q: 'tee' } } })`.
- Working on Showroom itself: after changing a route, request rules, a Data's `rules()` or a resource, run `composer client:generate` (Scramble export from the workbench, then `npm --prefix client ci` and `npm --prefix client run generate`) and commit `openapi.json` and `client/`. `tests/OpenApi/OpenApiTest.php` fails while either is stale.

### 6. Choose a search engine

- `showroom.search.engine`: `null` (default: `scout` when `laravel/scout` is installed, `database` otherwise), `database`, `scout`, or a class implementing `RefactorCircus\Showroom\Domains\Search\Contracts\SearchEngine`.
- Run a queue worker: index syncs (`SyncProductIndex`, and `QueueProductSyncs` for changes that reach many products) and value purges are queued. Rebuild with `php artisan showroom:search:reindex`. Wrap bulk product writes in `app(ProductIndex::class)->deferring(fn () => ...)` to send their syncs together. The database engine suits up to tens of thousands of products; free-text `search` scans JSON values, so use Scout beyond that.

### 7. React to changes

Listen to action events (`RefactorCircus\Showroom\Domains\Attribute\Events\AttributeCreatedActionEvent`, or the `RefactorCircus\Keystone\Contracts\ActionFinishedEvent` family) or model events (`RefactorCircus\Keystone\Contracts\ModelLifecycleEvent`). Every Action writes inside a database transaction, and its finished event fires only once that commits. The Impex flow steps fire the same pairs (`RefactorCircus\Showroom\Domains\Transfer\Events\ProductRowImportedActionEvent`, `ProductPagesExportedActionEvent`, `ProductExportJoinedActionEvent`, `FeedDeliveredActionEvent` and their starting events).

To follow every product whose presentation may have changed (own edits, transitions, and changes inherited from models, families, categories, owners or channels), listen to `RefactorCircus\Showroom\Domains\Search\Events\ProductsQueuedForSync` (`$event->ids`, product ids). It fires inside the write's transaction, before the index sync is queued; product webhooks are built on it.

## Rules, References, and Templates

- Codes (`^[a-z][a-z0-9_]*$`, options may start with a digit) and attribute types never change after creation; updates that send them fail validation.
- Types: `text`, `textarea`, `number`, `decimal`, `boolean`, `date`, `select`, `multiselect`, `price`, `metric`. Settings are type-specific; `metric` requires `metric_family` and `default_unit`.
- Only `select` and `multiselect` take options. `is_unique` only for text, number, decimal, date.
- A group holding attributes cannot be deleted (`AttributeGroupNotEmptyException`, HTTP 409).
- A family's `attributes` is its whole membership (`[['attribute' => 'size', 'is_required' => true]]`), replaced on update; `label_attribute` must be a text attribute in the family, and such an attribute cannot be deleted.
- A family sets the completeness standard, not a limit: a simple product may hold values for any existing attribute, in its family or not, and every value is returned. Product models and variant products hold only their family variant level's attributes.
- Values are lists of slots per attribute: `['name' => [['locale' => null, 'scope' => null, 'data' => 'Tee']]]`. Updates patch only the slots sent; `data => null` clears one. Decimal and amounts come back as strings.
- Product `identifier`s never change. Unique attributes are not localizable or scopable.
- Variants: a family variant has 1–2 levels of axes (select, boolean, metric); root models hold common values, variant products (`parent` = last-level model) hold last-level values and must fill every axis with a distinct combination.
- Owners: owner types set `parent_types` (null = any), `can_be_root`, `owns_products`; owner codes are globally unique; `parent` on update moves a subtree. Assign `owner` to simple products and root product models only; filter products with `owner` to include the whole subtree.
- Categories: a root category is a tree; `categories` on products/models is the full list of codes (replaced on update); variants inherit models' categories; filter products with `category` to include the whole branch; only leaf categories can be deleted.
- Assets: set `showroom.media.disk` (S3 on Vapor); create with exactly one of `file`, `path` (already on the disk, e.g. presigned upload) or `url`; link with `type` (`product`, `product_model`, `owner`), `target` and `role`; variants inherit model assets.
- Create locales and channels before writing localizable/scopable values: localizable values need an existing `locale`, scopable an existing channel as `scope`, both together one of that channel's locales; scoped prices use the channel's currencies. Read one channel with `scope` + `locales[]`.
- Associations: `associations` for plain types (`{type: {products: [...], product_models: [...]}}`), `quantified_associations` for quantified ones (`{identifier, quantity}` items); each type sent replaces its targets; two-way types mirror themselves.
- Workflow: transitions `submit`, `approve`, `reject`, `publish` (needs `approved` unless `showroom.workflow.require_approval` is off), `unpublish`, `archive`, `restore`; storefronts read `/versions/published`; editing an approved product returns it to draft. Completeness comes from family requirements (`required_channels` narrows them); search with `complete[scope]`/`complete[min]`.
- Import/export (through `refactor-circus/impex`, a dependency; with `showroom.transfers.enabled` `false` the start endpoints are not registered (404), the start tools are not offered and no flow or stream is registered): flows `showroom:import-products` (a `.csv`/`.jsonl` given as `file`, `url` or `asset`; `mode` `upsert`/`create`/`update`), `showroom:upsert-products` (bind an Impex inbound channel's `flow` to it for ERP pushes), `showroom:export-products` (any search filters, `format`, `published`; result names the file asset), `showroom:feed:{name}` per `showroom.impex.feeds` entry (a channel's published products, optional `url` delivery; schedule via `impex.schedule`). CSV uses Akeneo columns: `code`, `code-locale`, `code-scope`, `code-locale-scope`, `price-USD`, `weight` + `weight-unit`. Rows may all fail by default; set `showroom.impex.allow_failures` (a share) to fail the run. A feed can deliver through an Impex outbound channel with `deliver_through`: the run completes once the channel has accepted the file, and its result's `delivery.message_id` names the ledger message whose `sent_at` says it arrived.
- Product webhooks (`showroom.impex.webhooks.enabled`, off by default, and only while `showroom.transfers.enabled` is on): published products are the Impex stream `showroom.products`; vendors subscribe on Impex's subscriber API (`POST /impex/subscriber/subscriptions` with `stream`, `topics` from `content`/`pricing`/`assets`/`resources`/`catalog`, `filter` of `categories`/`owners`/`families`/`models` codes or `subjects` SKUs, `format` `thin`/`slice`/`full`, `options.channel`/`options.locales`, and `endpoint.url` or none for the feed). Never send product data to vendors any other way. Topics are append-only.
- Polling helpers: `updated_since` on the product list and `list-products-tool` (filters on `changed_at`, which every change a product shows moves, inherited ones included); ETag/`If-None-Match` → `304` on product show. Vendor subscriptions are managed with Impex's MCP tools (`list-streams-tool`, `create-subscription-tool`, …).
- Labels are a locale map: `['en' => 'Color']`; `$model->label()` resolves the current locale.
- Config keys, shared suite sections first: `routes.*`, `mcp.*`, `authorization.enabled`, `policies`, `audit.enabled`, `cortex.*`; then `tables.*`, `stats.cache_seconds`, `workflow.*`, `products.identifier_pattern`, `lookup.*`, `transfers.enabled`, `impex.*`, `media.*`, `search.*`, `pagination.*`. Showroom 2's `impex.enabled` is gone; a published `false` still switches transfers off, so move it to `transfers.enabled`.

## Examples

```php
use RefactorCircus\Showroom\Domains\Attribute\Actions\CreateAttributeAction;
use RefactorCircus\Showroom\Domains\Attribute\Actions\CreateAttributeGroupAction;
use RefactorCircus\Showroom\Domains\Attribute\Actions\CreateAttributeOptionAction;
use RefactorCircus\Showroom\Domains\Attribute\Data\CreateAttributeData;
use RefactorCircus\Showroom\Domains\Attribute\Data\CreateAttributeGroupData;
use RefactorCircus\Showroom\Domains\Attribute\Data\CreateAttributeOptionData;

app(CreateAttributeGroupAction::class)->execute(CreateAttributeGroupData::from(['code' => 'marketing', 'labels' => ['en' => 'Marketing']]));

$color = app(CreateAttributeAction::class)->execute(CreateAttributeData::from([
    'code' => 'color',
    'type' => 'select',
    'group' => 'marketing',
    'labels' => ['en' => 'Color'],
]));

app(CreateAttributeOptionAction::class)->execute($color, CreateAttributeOptionData::from(['code' => 'red', 'labels' => ['en' => 'Red']]));

app(\RefactorCircus\Showroom\Domains\Family\Actions\CreateFamilyAction::class)->execute(\RefactorCircus\Showroom\Domains\Family\Data\CreateFamilyData::from([
    'code' => 'shirts',
    'attributes' => [['attribute' => 'color', 'is_required' => true]],
]));

app(\RefactorCircus\Showroom\Domains\Product\Actions\CreateProductAction::class)->execute(\RefactorCircus\Showroom\Domains\Product\Data\CreateProductData::from([
    'identifier' => 'SHIRT-RED',
    'family' => 'shirts',
    'values' => ['color' => [['locale' => null, 'scope' => null, 'data' => 'red']]],
]));

$page = app(\RefactorCircus\Showroom\Domains\Product\Actions\ListProductsAction::class)->execute(\RefactorCircus\Showroom\Domains\Product\Data\ListProductsData::from([
    'filters' => [['attribute' => 'color', 'operator' => '=', 'value' => 'red']],
]));
```

```php
// Validate a request with the Data's own rules, then execute the Action.
app(CreateAttributeAction::class)->execute(CreateAttributeData::from($request->all()));
```

## Anti-patterns

- creating or updating the models (`RefactorCircus\Showroom\Domains\*\Models\*Model`, such as `ProductModel` for products and `ProductModelModel` for product models) directly instead of through Actions, which skips validation, catalog rules and events
- renaming a code or changing a type — create a new attribute instead
- sending a partial `attributes` list to `UpdateFamilyAction` expecting it to append; it replaces the membership
- querying product `values` JSON directly for listings instead of `ListProductsAction`, which goes through the configured search engine
- writing to the `values` column directly, which skips validation, uniqueness and index syncing
- adding per-product-type migrations or columns for attributes; attributes are defined at runtime
- exposing the API or the MCP web transport without authentication middleware
