# Installation

```bash
composer require refactor-circus/showroom

php artisan vendor:publish --tag="showroom-migrations"
php artisan vendor:publish --tag="impex-migrations"
php artisan migrate
```

Showroom requires PHP 8.5 and Laravel 13. It ships a JSON API and an MCP server (on `laravel/mcp`), and no UI; see the README for the TypeScript client and an admin panel. For product search beyond the database, add `laravel/scout` with a Scout engine (picked automatically once installed) — see [Search](05-search.md).

Showroom requires `refactor-circus/keystone`, `refactor-circus/keen` and `refactor-circus/impex`, and Composer installs them with it. Their service providers are discovered; keep them loaded. `php artisan migrate` creates Keen's tables with Showroom's, and Impex's once its migrations are published (`impex-migrations`).

- **Keen** is a dependency: it records every change Showroom makes in its audit log and serves Showroom's history, `GET /showroom/history` and the MCP tool `list-showroom-history-tool`. Set `showroom.audit.enabled` to `false` to keep Showroom out of the audit log; the route then answers `404` and the tool is not offered.
- **Impex** is a dependency: imports, exports, feeds and product webhooks run as Impex flows. Set `showroom.transfers.enabled` to `false` to switch them off. See [Import, export and feeds](12-impex.md).
- **Cortex** (`refactor-circus/cortex`) is optional. When it is installed, Cortex offers Showroom's MCP server and tools itself, read from `showroom.cortex.*`; see [MCP](10-mcp.md#cortex).

Asset files go to `showroom.media.disk` — use S3 or another object store on Vapor and Lambda. See [Media](08-media.md).

Run a queue worker: completeness scores and the search index are refreshed by queued jobs after each write, as are value purges after an attribute, option, locale or channel is deleted.

## Publishing

| Tag | Publishes |
|---|---|
| `showroom` | Everything below |
| `showroom-config` | `config/showroom.php` |
| `showroom-migrations` | The catalog migrations |
| `showroom-lang` | Translations, to `lang/vendor/showroom` |

## Securing the surfaces

- **HTTP API:** on by default behind `['api', 'auth:api']` (Passport). To use another guard, replace `auth:api` in `showroom.routes.middleware` (for example `['api', 'auth:sanctum']`); always keep an authentication middleware. The value must be a list of strings: any other value, a single string such as `'api'` included, falls back to `['api', 'auth:api']`. Keen's history route runs behind the same list. With `showroom.authorization.enabled` on — the default — every call also passes the policies in `showroom.policies`; off, every signed-in caller may do everything.
- **MCP:** the web transport is on by default behind the same `['api', 'auth:api']` (`showroom.mcp.web.middleware`); keep an authentication middleware there. The local server (`php artisan mcp:start showroom`) is on only when `APP_ENV=local`.

## Tables

All tables are prefixed `showroom_`: `showroom_attribute_groups`, `showroom_attributes`, `showroom_attribute_options`, `showroom_families`, `showroom_family_attributes`, `showroom_family_variants`, `showroom_family_variant_attributes`, `showroom_product_models`, `showroom_products`, `showroom_product_unique_values`, `showroom_owner_types`, `showroom_owner_type_parents`, `showroom_owners`, `showroom_categories`, `showroom_category_product`, `showroom_category_product_model`, `showroom_assets`, `showroom_asset_links`, `showroom_locales`, `showroom_channels`, `showroom_channel_locale`, `showroom_association_types`, `showroom_associations`, `showroom_product_completeness`, `showroom_versions`. Keys are ULIDs. Rename any of them before migrating with `showroom.tables` (keyed by the name without `showroom_`).

Owners and categories are trees stored as materialized paths (`/root-id/…/own-id/`, 27 characters a level), and a subtree is one prefix match on `path`. The column stays `text`; `2026_10_12_000001_add_showroom_performance_indexes` gives each driver the index its prefix `LIKE` can use: a 255-character prefix index on MySQL/MariaDB (the first nine levels; deeper trees still narrow by them), `text_pattern_ops` on PostgreSQL (a plain index serves prefix `LIKE` only under the `C` collation), and `COLLATE NOCASE` on SQLite. SQL Server cannot index `nvarchar(max)`, so it has none. The same migration indexes the foreign keys PostgreSQL and SQLite leave unindexed, and products' `created_at`, `updated_at` and `published_version`. Publish the migrations again (`--tag="showroom-migrations"`) to pick it up.
