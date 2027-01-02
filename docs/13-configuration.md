# Configuration

Publish with `php artisan vendor:publish --tag="showroom-config"`.

| Key | Default | Meaning |
|---|---|---|
| `routes.enabled` | `true` | Register the HTTP API (`SHOWROOM_ROUTES_ENABLED`) |
| `routes.prefix` | `showroom` | API path prefix |
| `routes.middleware` | `['api', 'auth:api']` | API middleware, as a list of strings: Passport's `api` guard by default. Any other value, a single string such as `'api'` included, falls back to `['api', 'auth:api']`. The history route runs behind it too. Replace `auth:api` to use another guard (`['api', 'auth:sanctum']`); always keep an authentication middleware |
| `mcp.web.enabled` | `true` | Serve MCP over HTTP (`SHOWROOM_MCP_WEB_ENABLED`) |
| `mcp.web.route` | `mcp/showroom` | MCP web route |
| `mcp.web.middleware` | `['api', 'auth:api']` | MCP web middleware: Passport's `api` guard by default, like the API |
| `mcp.local.enabled` | `APP_ENV === 'local'` | Register the local (stdio) MCP server, `php artisan mcp:start showroom` (`SHOWROOM_MCP_LOCAL_ENABLED`). It runs as no user: keep it to local development |
| `mcp.local.handle` | `showroom` | Local server handle |
| `authorization.enabled` | `true` | Check every API and MCP call against `policies` and Showroom's permissions (`SHOWROOM_AUTHORIZATION_ENABLED`). Off, every signed-in caller may do everything; the route middleware still requires a sign-in. A v2.0 config's plain bool `authorization` is still read |
| `policies` | bundled policies | Model ⇒ policy class used by the Gate; every model has one, and associations, versions, completeness scores and searchable products follow their product's, external ids their product's or owner's. `FlagPolicy`'s `assign` ability decides who may change a product's or owner's flags; see [Flags](14-flags.md) |
| `tables.*` | `showroom_*` | The table each record lives in, by key (`products`, `product_models`, `categories`, `external_ids`, `flags`, `flag_assignments`, ...). Set before migrating; keys left out keep their default |
| `audit.enabled` | `true` | Keen, a dependency, records Showroom's changes; Showroom serves its history through Keen, `GET /showroom/history` and `list-showroom-history-tool` (`SHOWROOM_AUDIT_ENABLED`); `false` keeps Showroom out of the audit log, and the route answers `404` and the tool is not offered |
| `keen.history.routes` | `true` | Whether Showroom registers `GET /showroom/history` (`SHOWROOM_KEEN_HISTORY_ROUTES`); only the boolean `true` serves it. Re-run `route:cache` after changing it |
| `keen.history.mcp` | `true` | Whether the MCP server offers `list-showroom-history-tool` (`SHOWROOM_KEEN_HISTORY_MCP`); only the boolean `true` offers it |
| `spotlight.enabled` | `true` | With Spotlight installed, track the events below for signed-in users (`SHOWROOM_SPOTLIGHT_ENABLED`); the starting value of the `showroom.spotlight` flag |
| `spotlight.events` | 52 events | The events Spotlight tracks, by class, and the name of each in your analytics |
| `cortex.enabled` | `true` | When refactor-circus/cortex is installed, Cortex offers Showroom's server and tools itself, reading these keys; `false` keeps Showroom out of Cortex (`SHOWROOM_CORTEX_ENABLED`) |
| `cortex.server` | `showroom` | Server name in Cortex |
| `cortex.tools` | `null` | Tool names Cortex offers, or `null` for all |
| `stats.cache_seconds` | `60` | How long `GET /showroom/stats` keeps its completeness figures, which read every stored score; `0` reads them fresh on every call. Negative values count as `0` |
| `workflow.require_approval` | `true` | Publish only approved products |
| `workflow.require_complete` | `false` | Submit only products 100% complete on every channel and locale |
| `products.identifier_pattern` | `/^[^\s\p{C}](?:[^\p{C}]{0,189}[^\s\p{C}])?$/uD` | The regular expression a new product's `identifier` must match, on top of unique and at most 191 characters. The default takes any SKU, spaces and `/` included, and refuses an empty one, leading or trailing whitespace and control characters. A stricter pattern fails non-matching products at `identifier`; one that doesn't compile throws |
| `lookup.products` | `id` | The key products are found by in API URLs, MCP `product` arguments and the show, update, delete, transition, versions and revert actions: `id` (the ULID) or `slug`. `?by=` or a `by` tool argument overrides it for one call. Any other value throws at boot |
| `lookup.owners` | `id` | The same for owners: `id` or `slug` |
| `transfers.enabled` | `true` | Whether imports, exports, feeds and product webhooks run, through Impex, a dependency (`SHOWROOM_TRANSFERS_ENABLED`). `false` switches them all off: no transfer route, tool, flow or stream, and starting a run from code throws `TransfersDisabledException` (`501`). A published Showroom 2 `impex.enabled` set to `false` still switches them off; move it here |
| `impex.chunk` | `500` | Records per chunk of an import or upsert run; each chunk is one `UpsertProductsAction` call |
| `impex.allow_failures` | `1.0` | Share of import rows that may fail before the run fails |
| `impex.tries` | `1` | Attempts per import chunk |
| `impex.export_page_size` | `500` | Products per export page |
| `impex.export_path` | `showroom/exports` | Folder export files are written under, on the media disk |
| `impex.feeds` | `[]` | Syndication feeds: `channel`, `format`, `url`, `ledger_channel`, `deliver_through` (an Impex outbound channel to send the file through instead of `POST`ing it to `url`) |
| `impex.webhooks.enabled` | `false` | Offer published products to Impex subscribers as a stream, while `transfers.enabled` is on; once on, every product write is compared with what subscribers last saw |
| `impex.webhooks.stream` | `showroom.products` | The stream's key |
| `impex.webhooks.stream_class` | `ProductStream::class` | The stream class registered with Impex; extend `RefactorCircus\Showroom\Impex\Webhooks\ProductStream` to change it |
| `impex.webhooks.topics` | `content`, `pricing`, `assets`, `resources`, `catalog` | Topics subscribers choose from, in a fixed order: append, never reorder or remove. Each claims attribute values by `types` or attribute `groups`, product `fields`, or linked `assets` (`true`); the `default` topic takes the rest |
| `impex.webhooks.formatters` | `[]` | Extra payload formats, name ⇒ Impex `Formatter` class, beside `thin`, `slice` and `full` |
| `media.disk` | `null` | Disk for asset files (null: the app default) |
| `media.path` | `showroom/assets` | Folder assets are written under |
| `media.max_kilobytes` | `51200` | Largest file accepted |
| `media.mime_types` | `null` | Allowed MIME types, or null for any |
| `media.temporary_urls` | `null` | Minutes a signed URL lasts; null for plain URLs |
| `media.delete_files` | `true` | Delete the file when its asset is deleted |
| `media.download_timeout` | `30` | Seconds allowed to fetch an asset from a URL |
| `search.engine` | `null` | `null` (Scout when installed, else database), `database`, `scout`, or a `SearchEngine` class |
| `search.queue.connection` | `null` | Queue connection for index syncs (null: default) |
| `search.queue.queue` | `null` | Queue name for index syncs |
| `search.scout.index` | `showroom_products` | Scout index name (the products table's name when unset) |
| `pagination.per_page` | `25` | Default page size for every listing |
| `pagination.max_per_page` | `100` | Largest `per_page` a caller may ask for |
