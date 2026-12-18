# HTTP API

Routes are registered under `showroom.routes.prefix` (default `showroom`) with `showroom.routes.middleware` (default `['api', 'auth:api']`: Laravel Passport, see the README's "Authentication"). The middleware is a list of strings; any other value, a single string such as `'api'` included, falls back to `['api', 'auth:api']`. Disable the routes with `showroom.routes.enabled`.

## Endpoints

| Method | Path | Action |
|---|---|---|
| `GET` | `/showroom/attribute-groups` | `ListAttributeGroupsAction` — `search`, `cursor`, `per_page` |
| `POST` | `/showroom/attribute-groups` | `CreateAttributeGroupAction` → `201` |
| `GET` | `/showroom/attribute-groups/{group}` | `ShowAttributeGroupAction`, with its attributes |
| `PATCH` | `/showroom/attribute-groups/{group}` | `UpdateAttributeGroupAction` |
| `DELETE` | `/showroom/attribute-groups/{group}` | `DeleteAttributeGroupAction` → `204` |
| `GET` | `/showroom/attributes` | `ListAttributesAction` — `type`, `group`, `search`, `cursor`, `per_page` |
| `POST` | `/showroom/attributes` | `CreateAttributeAction` → `201` |
| `GET` | `/showroom/attributes/{attribute}` | `ShowAttributeAction`, with options for select types |
| `PATCH` | `/showroom/attributes/{attribute}` | `UpdateAttributeAction` |
| `DELETE` | `/showroom/attributes/{attribute}` | `DeleteAttributeAction` → `204` |
| `GET` | `/showroom/attributes/{attribute}/options` | `ListAttributeOptionsAction` — `search`, `cursor`, `per_page` |
| `POST` | `/showroom/attributes/{attribute}/options` | `CreateAttributeOptionAction` → `201` |
| `PATCH` | `/showroom/attributes/{attribute}/options/{option}` | `UpdateAttributeOptionAction` |
| `DELETE` | `/showroom/attributes/{attribute}/options/{option}` | `DeleteAttributeOptionAction` → `204` |
| `GET` | `/showroom/families` | `ListFamiliesAction` — `search`, `attribute`, `cursor`, `per_page` |
| `POST` | `/showroom/families` | `CreateFamilyAction` → `201` |
| `GET` | `/showroom/families/{family}` | `ShowFamilyAction`, with its attributes |
| `PATCH` | `/showroom/families/{family}` | `UpdateFamilyAction` |
| `DELETE` | `/showroom/families/{family}` | `DeleteFamilyAction` → `204` |
| `GET` | `/showroom/family-variants` | `ListFamilyVariantsAction` — `family`, `search`, `cursor`, `per_page` |
| `POST` | `/showroom/family-variants` | `CreateFamilyVariantAction` → `201` |
| `GET` | `/showroom/family-variants/{familyVariant}` | `ShowFamilyVariantAction`, with levels and common attributes |
| `PATCH` | `/showroom/family-variants/{familyVariant}` | `UpdateFamilyVariantAction` |
| `DELETE` | `/showroom/family-variants/{familyVariant}` | `DeleteFamilyVariantAction` → `204` |
| `GET` | `/showroom/product-models` | `ListProductModelsAction` — `family_variant`, `parent`, `roots`, `search`, `cursor`, `per_page` |
| `POST` | `/showroom/product-models` | `CreateProductModelAction` → `201` |
| `GET` | `/showroom/product-models/{productModel}` | `ShowProductModelAction`, with sub-models and products |
| `PATCH` | `/showroom/product-models/{productModel}` | `UpdateProductModelAction` |
| `DELETE` | `/showroom/product-models/{productModel}` | `DeleteProductModelAction` → `204` |
| `GET` | `/showroom/assets` | `ListAssetsAction` — `search`, `type`, `product`, `product_model`, `owner`, `role`, `cursor`, `per_page` |
| `POST` | `/showroom/assets` | `CreateAssetAction` — `file`, `path` or `url` → `201` |
| `GET` | `/showroom/assets/{asset}` | `ShowAssetAction`, with its links |
| `PATCH` | `/showroom/assets/{asset}` | `UpdateAssetAction` — labels, or replace the file (multipart: POST with `_method=PATCH`) |
| `DELETE` | `/showroom/assets/{asset}` | `DeleteAssetAction` → `204` |
| `POST` | `/showroom/assets/{asset}/links` | `AttachAssetAction` — `type`, `target`, `role`, `sort_order` |
| `DELETE` | `/showroom/assets/{asset}/links` | `DetachAssetAction` — `type`, `target`, optional `role` |
| `GET` | `/showroom/association-types` | `ListAssociationTypesAction` — `search`, `cursor`, `per_page` |
| `POST` | `/showroom/association-types` | `CreateAssociationTypeAction` → `201` |
| `GET` / `PATCH` / `DELETE` | `/showroom/association-types/{associationType}` | Show / update labels / delete |
| `GET` | `/showroom/locales` | `ListLocalesAction` — `search`, `cursor`, `per_page` |
| `POST` | `/showroom/locales` | `CreateLocaleAction` → `201` |
| `GET` / `PATCH` / `DELETE` | `/showroom/locales/{locale}` | Show / update labels / delete |
| `GET` | `/showroom/channels` | `ListChannelsAction` — `search`, `cursor`, `per_page` |
| `POST` | `/showroom/channels` | `CreateChannelAction` → `201` |
| `GET` / `PATCH` / `DELETE` | `/showroom/channels/{channel}` | Show / update / delete |
| `GET` | `/showroom/categories` | `ListCategoriesAction` — `roots`, `parent`, `under`, `search`, `cursor`, `per_page` |
| `POST` | `/showroom/categories` | `CreateCategoryAction` → `201` |
| `GET` | `/showroom/categories/{category}` | `ShowCategoryAction`, with its chain and children |
| `PATCH` | `/showroom/categories/{category}` | `UpdateCategoryAction` — labels, order, or move with `parent` |
| `DELETE` | `/showroom/categories/{category}` | `DeleteCategoryAction` → `204` |
| `GET` | `/showroom/owner-types` | `ListOwnerTypesAction` — `search`, `cursor`, `per_page` |
| `POST` | `/showroom/owner-types` | `CreateOwnerTypeAction` → `201` |
| `GET` | `/showroom/owner-types/{ownerType}` | `ShowOwnerTypeAction` |
| `PATCH` | `/showroom/owner-types/{ownerType}` | `UpdateOwnerTypeAction` |
| `DELETE` | `/showroom/owner-types/{ownerType}` | `DeleteOwnerTypeAction` → `204` |
| `GET` | `/showroom/owners` | `ListOwnersAction` — `type`, `parent`, `under`, `roots`, `external[{source}]`, `flags[]`, `search`, `cursor`, `per_page` |
| `POST` | `/showroom/owners` | `CreateOwnerAction` → `201` |
| `GET` | `/showroom/owners/{owner}` | `ShowOwnerAction`, with its chain and children |
| `PATCH` | `/showroom/owners/{owner}` | `UpdateOwnerAction` — labels, external ids, flags, or move with `parent` |
| `DELETE` | `/showroom/owners/{owner}` | `DeleteOwnerAction` → `204` |
| `GET` | `/showroom/flags` | `ListFlagsAction` — `search`, `cursor`, `per_page`; see [Flags](14-flags.md) |
| `POST` | `/showroom/flags` | `CreateFlagAction` → `201` |
| `GET` / `PATCH` / `DELETE` | `/showroom/flags/{flag}` | Show / update labels, `applies_to`, sort order / delete an unassigned flag |
| `GET` | `/showroom/products` | `ListProductsAction` — search, `external[{source}]`, `flags[]`, `updated_since`; see [Search](05-search.md) |
| `POST` | `/showroom/products` | `CreateProductAction` → `201` |
| `GET` | `/showroom/products/{product}` | `ShowProductAction`, with inherited values — `scope`, `locales[]`; `ETag`, `304` on `If-None-Match` |
| `PATCH` | `/showroom/products/{product}` | `UpdateProductAction` |
| `DELETE` | `/showroom/products/{product}` | `DeleteProductAction` → `204` |
| `POST` | `/showroom/products/{product}/transitions` | `TransitionProductAction` — `transition`, `comment` |
| `GET` | `/showroom/products/{product}/versions` | `ListProductVersionsAction` — `action`, `cursor`, `per_page` |
| `GET` | `/showroom/products/{product}/versions/{version}` | `ShowProductVersionAction` — a number, `latest` or `published` |
| `POST` | `/showroom/products/{product}/revert` | `RevertProductAction` — `version`, `comment` |
| `POST` | `/showroom/imports` | `StartImportAction` → `202` with the Impex run — `file`, `url` or `asset`, `format`, `mode`; see [Import, export and feeds](12-impex.md) |
| `POST` | `/showroom/exports` | `StartExportAction` → `202` with the Impex run — search filters, `format`, `code`, `published` |
| `GET` | `/showroom/stats` | `ShowCatalogStatsAction` — status counts, completeness, review queue, newest versions; see [Catalog stats](#catalog-stats) |
| `GET` | `/showroom/search` | `SearchCatalogAction` — `q`, `type`, `limit`; see [Catalog search](#catalog-search) |
| `GET` | `/showroom/settings-summary` | `ShowSettingsSummaryAction`; see [Settings summary](#settings-summary) |
| `GET` | `/showroom/history` | Served through Keen while `showroom.keen.history.routes` is on: Showroom's audit history, newest first — `subject_type` with `subject_id`, `action`, `cursor`, `per_page`; see [History](#history) |

Path parameters are codes, except for products and owners. An option is looked up within its attribute.

## Product and owner keys

`{product}` and `{owner}` take the record's ULID `id` by default. `showroom.lookup.products` and `showroom.lookup.owners` (`id` or `slug`) change the key, and `?by=id` or `?by=slug` picks it for one request, whatever the config says:

```http
GET /showroom/products/01JC5Y3Q8W2N4V6T9R7K1M3P5X
GET /showroom/products/83al-ic-40-4-red-alum?by=slug
```

A product's identifier or an owner's code never binds: it answers `404`. A `by` that isn't `id` or `slug` answers `422` at `by`. Every product and owner resource returns `id` and `slug`, with the `identifier` or `code`, so a client can keep whichever key it needs. Request bodies and filters (`parent`, `owner`, associations, `?owner=`) still name records by identifier or code. See [Looking up a product](04-products.md#looking-up-a-product).

`slug`, `effective_flags` and a product's `effective_enabled` are read-only: a create or update that sends them is refused at those keys. Strip them before sending a resource back.

## Example

```http
POST /showroom/attributes
Content-Type: application/json

{"code": "color", "type": "select", "group": "marketing", "labels": {"en": "Color"}}
```

```json
{
  "data": {
    "id": "01J...",
    "code": "color",
    "type": "select",
    "group": "marketing",
    "labels": {"en": "Color"},
    "is_unique": false,
    "is_localizable": false,
    "is_scopable": false,
    "settings": [],
    "sort_order": 0,
    "options": [],
    "created_at": "2026-09-29T09:00:00+00:00",
    "updated_at": "2026-09-29T09:00:00+00:00",
    "changed_at": "2026-09-29T09:00:00+00:00"
  }
}
```

## Pagination

Product search is page-numbered (`page`, `per_page`, `meta.total`). Other listings are cursor paginated in display order (`sort_order`, then `code`). Pass `meta.next_cursor` back as `cursor`. `per_page` defaults to `showroom.pagination.per_page` and is capped at `showroom.pagination.max_per_page`.

## Polling products

Clients that poll the catalog have two helpers:

- `GET /showroom/products?updated_since=2026-10-01T00:00:00Z` lists products where anything they show changed at or after that moment — inherited changes, refilings, associations and assets included. It filters on each product's `changed_at`, which the API returns; see [Search](05-search.md#changed-since).
- `GET /showroom/products/{product}` carries an `ETag` of its body. Send it back as `If-None-Match` and an unchanged product answers `304 Not Modified` with no body. The tag covers the response as asked for, so the same product read with other `scope` or `locales[]` has another tag.

Vendors who need every change, inherited ones included, subscribe to product webhooks instead of polling; see [Import, export and feeds](12-impex.md#product-webhooks).

## Catalog stats

`GET /showroom/stats` (`showroom.stats.show`) is the catalog at a glance, for a front end's overview page. It needs `viewAny` on products (`showroom.products.view`).

```json
{"data": {
  "status": {"counts": {"draft": 3, "in_review": 1, "approved": 4, "archived": 0}, "published": 2},
  "completeness": [{"channel": "web", "locale": "en_GB", "products": 8, "complete": 5, "average": 81}],
  "review_queue": {"products": [{"id": "01J...", "identifier": "SKU-1", "slug": "sku-1", "status": "in_review", "updated_at": "..."}], "total": 1},
  "recent_versions": [{"version": 3, "action": "updated", "comment": null, "author": {"type": "user", "id": 1}, "changes": {}, "created_at": "...", "subject": {"type": "product", "id": "01J...", "key": "SKU-1"}}]
}}
```

- `status`: `counts` has every status, `0` for one no product holds; `published` counts products with a published version.
- `completeness`: one row per channel and locale with stored scores, ordered by channel code then locale code. `complete` counts products at 100%, and `average` is the rounded mean. These rows read every stored score, so they are cached for `showroom.stats.cache_seconds` (default `60`); `0` reads them fresh on every call. The other sections are never cached.
- `review_queue`: the 5 `in_review` products waiting longest (oldest `updated_at` first), and `total`, every product in review.
- `recent_versions`: the 8 newest versions, each with the product or product model it belongs to as `subject` (`type` is `product` or `product_model`; `key` is the identifier or code).

The call costs the same number of queries however large the catalog. `show-catalog-stats-tool` answers the same payload over MCP.

## Catalog search

`GET /showroom/search?q=tee` (`showroom.search.index`) searches every kind of record at once, for a front end's quick search. It answers a flat list of hits, by type in this order:

| `type` | Matches | Order |
|---|---|---|
| `products` | identifier prefix | identifier |
| `assets` | code, label or filename | newest first |
| `categories`, `owners`, `families`, `attributes`, `attribute_groups` | code or label | code |

```json
{"data": [{"type": "owners", "id": "01J...", "code": "acme", "label": "Acme", "subtitle": "acme · vendor"}]}
```

For products, `code` and `label` are the identifier and `subtitle` is `null`. Showroom returns no links: build them from `type` and `id`.

- `q` is required, at most 191 characters.
- `type` limits the search to one of the types above.
- `limit` caps the hits per type: 1 to 20, default 5.

Anything else answers `422`. With `showroom.authorization` on, only the types the caller may list (`viewAny` on their model in `showroom.policies`) are searched; a type they may not list adds no hits, and a caller who may list none of the requested types gets `403`. With it off, every type is searched. `search-catalog-tool` takes the same arguments over MCP.

## Settings summary

`GET /showroom/settings-summary` (`showroom.settings-summary.show`) reports how the API and MCP server are set up, for a front end's settings panel. It needs the `showroom.settings.view` ability. Each value is read from the config and cast:

```json
{"data": {
  "authorization": true,
  "routes": {"enabled": true, "prefix": "showroom", "middleware": ["api", "auth:api"]},
  "mcp": {"web": {"enabled": false, "route": "mcp/showroom", "middleware": ["api", "auth:api"]}, "local": {"enabled": false, "handle": "showroom"}},
  "pagination": {"per_page": 25, "max_per_page": 100}
}}
```

It describes host configuration, so it has no MCP tool. `routes.middleware` is reported as the routes run behind it: a list of strings as configured, and `['api', 'auth:api']` for any other value.

## History

refactor-circus/keen, a dependency, records every change Showroom makes, and Showroom serves that history through it while `showroom.keen.history.routes` / `showroom.keen.history.mcp` (`SHOWROOM_KEEN_HISTORY_ROUTES`, `SHOWROOM_KEEN_HISTORY_MCP`, both on by default; only the boolean `true` serves): `GET /showroom/history` (`showroom.history.index`), in Showroom's route group, under `showroom.routes.prefix` and behind `showroom.routes.middleware`, and the MCP tool `list-showroom-history-tool`. Filter one record's history with `subject_type` and `subject_id` together (one without the other answers `422`), or by `action`; pages come by cursor (`next_cursor`).

Showroom decides who may read it, through `Keen::authorizeHistory('showroom', ...)`: the caller needs `showroom.history.view`, and `view` on the record asked about (`viewAny` on its class once the record is gone). A guest gets `401` and a refused caller `403`. While `showroom.audit.enabled` is `false`, Keen records nothing of Showroom's and the route answers `404`.

## OpenAPI document

Every endpoint above is described in the package's `openapi.json`, from which the typed `@refactor-circus/showroom-client` in `client/` is generated. After changing a route, request rules or a resource, run `composer client:generate` and commit both; `tests/OpenApi/OpenApiTest.php` fails while either is stale. See the README's "OpenAPI and TypeScript client".

## Errors

| Status | When |
|---|---|
| `401` | Unauthenticated, with authorization on |
| `403` | Denied by a policy, with authorization on |
| `404` | Unknown code, or a product or owner key that matches nothing: `{"message": "Not found."}` |
| `409` | A catalog rule: deleting something still in use (a group with attributes, a family with products, a family variant with models, an attribute that labels a family or shapes a variant), options on a type that takes none. The body is `{"message": "..."}`. |
| `422` | Validation — including changing a code, type or identifier, sending a read-only `slug`, `effective_flags`, `effective_enabled` or `external_ids_synced_at`, an invalid `by`, invalid values, taken unique values or external ids, missing or duplicate axes, deleting an assigned flag — and search filters the engine cannot run |

## Authorization

With `showroom.authorization` on, every request needs an authenticated user and is checked against the model's policy from `showroom.policies`: `viewAny`, `view`, `create`, `update` and `delete`. Option endpoints also check `view` or `update` on the parent attribute. A product or owner write that changes its `flags` also needs `FlagPolicy`'s `assign` ability ([Flags](14-flags.md#the-assign-ability)). Workflow transitions ask the product policy's `transition` (approve and reject need `showroom.products.review`, publish and unpublish `showroom.products.publish`, the others `update`), and imports and exports its `import` and `export`. The bundled policies answer each check from Showroom's named abilities (`showroom.products.view`, `showroom.products.update`, ...; the README's "Permissions" lists them), asked of a role store or, without one, your app's Gate. Replace a policy to decide differently:

```php
'policies' => [
    \RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel::class => \App\Policies\CatalogAttributePolicy::class,
    // ...
],
```
