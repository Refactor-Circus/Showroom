# MCP

The same operations over MCP as over HTTP. Both surfaces call one Action, so they cannot drift — an arch test fails if an Action has no MCP tool. The one declared exception is `ShowSettingsSummaryAction` (`GET /showroom/settings-summary`): it describes host configuration for an admin panel, which an agent has no use for.

```php
// config/showroom.php — web on by default, local only under APP_ENV=local
'mcp' => [
    'web' => [
        'enabled' => filter_var(env('SHOWROOM_MCP_WEB_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'route' => 'mcp/showroom',
        'middleware' => ['api', 'auth:api'],
    ],
    'local' => [
        'enabled' => filter_var(env('SHOWROOM_MCP_LOCAL_ENABLED', env('APP_ENV') === 'local'), FILTER_VALIDATE_BOOLEAN),
        'handle' => 'showroom',
    ],
],
```

**The web transport signs in through Passport's `auth:api` by default**, like the API; replace it in `showroom.mcp.web.middleware` to use another guard. The tools change the catalog every product depends on, so keep an authentication middleware there. The local server (`php artisan mcp:start showroom`) runs as no user; it is on only when `APP_ENV=local`.

With `showroom.authorization.enabled` on (the default), each tool acts as the authenticated user and checks the same policy ability as its HTTP endpoint; a denied call answers `Unauthorized.`.

Every tool declares an output schema. Tools answer with the same resource as the HTTP API, under `data`; deletes answer `{"deleted": true, "code": ...}`. Lists carry their page under `meta`: `meta.next_cursor` (pass it back as `cursor`), or `meta.current_page`, `meta.last_page` and `meta.total` for `list-products-tool`, which also returns `facets`.

`list-showroom-history-tool` lists Showroom's audit history, newest first, with the same filters and rule as `GET /showroom/history` ([History](09-api.md#history)), and answers `{data, next_cursor}`. Showroom's server adds Keen's tool (`Keen::historyTools('showroom')`), among the tools behind `search_tools`, while Showroom audits and `showroom.keen.history.mcp` is the boolean `true` (`SHOWROOM_KEEN_HISTORY_MCP`, on by default); with `showroom.audit.enabled` `false` it is not offered. It is not in `ShowroomServer::TOOLS`.

## Tools

The server lists two entry points, `search_tools` and `execute_tools`, and keeps the Showroom tools behind them, so a client loads only the schemas it searches for:

```json
{ "calls": [{ "name": "list-attributes-tool", "arguments": {"type": "select"} }] }
```

| Tool | Action |
|---|---|
| `list-attribute-groups-tool` | Groups in display order. Cursor paginated. |
| `show-attribute-group-tool` | One group with its attributes |
| `create-attribute-group-tool` | Create a group |
| `update-attribute-group-tool` | Labels, sort order |
| `delete-attribute-group-tool` | Delete an empty group |
| `list-attributes-tool` | Filter by type, group, search. Cursor paginated. |
| `show-attribute-tool` | One attribute with group, settings and options |
| `create-attribute-tool` | Create an attribute |
| `update-attribute-tool` | Group, labels, flags, settings, sort order |
| `delete-attribute-tool` | Delete an attribute and its options |
| `list-attribute-options-tool` | Options of a select or multiselect attribute |
| `create-attribute-option-tool` | Add an option |
| `update-attribute-option-tool` | Labels, sort order |
| `delete-attribute-option-tool` | Delete an option |
| `list-families-tool` | Filter by search or an attribute they include. Cursor paginated. |
| `show-family-tool` | One family with its attributes and label attribute |
| `create-family-tool` | Create a family with its attributes |
| `update-family-tool` | Labels, attribute list (replaced whole), label attribute, sort order |
| `delete-family-tool` | Delete a family, keeping its attributes |
| `list-family-variants-tool` | By family. Cursor paginated. |
| `show-family-variant-tool` | Levels, axes and common attributes |
| `create-family-variant-tool` | One or two levels of axes |
| `update-family-variant-tool` | Labels; levels while unused |
| `delete-family-variant-tool` | Delete an unused family variant |
| `list-product-models-tool` | By family variant or parent. Cursor paginated. |
| `show-product-model-tool` | Values, sub-models and variant products |
| `create-product-model-tool` | Root model or sub-model |
| `update-product-model-tool` | Values; variants follow |
| `delete-product-model-tool` | With its sub-models and variants |
| `list-products-tool` | Search: text, family, `enabled`, `effective_enabled`, filters, `external`, `flags`, facets, sort, `updated_since`. Page-numbered. |
| `show-product-tool` | All values, inherited included |
| `create-product-tool` | Simple or variant product |
| `update-product-tool` | Family, enabled, values (patched), external ids, flags |
| `delete-product-tool` | Delete a product |
| `transition-product-tool` | Submit, approve, reject, publish, unpublish, archive, restore |
| `list-product-versions-tool` | History: actions, authors, changes |
| `show-product-version-tool` | A version, `latest` or `published`, with its snapshot |
| `revert-product-tool` | Restore an earlier version |
| `list-association-types-tool` / `show-association-type-tool` / `create-association-type-tool` / `update-association-type-tool` / `delete-association-type-tool` | Association types; associations are sent with the product and product model tools |
| `list-locales-tool` / `show-locale-tool` / `create-locale-tool` / `update-locale-tool` / `delete-locale-tool` | Locales |
| `list-channels-tool` / `show-channel-tool` / `create-channel-tool` / `update-channel-tool` / `delete-channel-tool` | Channels: locales, currencies, category tree |
| `list-assets-tool` | By type or linked record |
| `show-asset-tool` | URL and links |
| `create-asset-tool` | From a URL or a disk path |
| `update-asset-tool` | Labels, or replace the file |
| `delete-asset-tool` | Asset, links and file |
| `attach-asset-tool` | Link to a product, model or owner under a role |
| `detach-asset-tool` | Unlink |
| `list-categories-tool` | Trees, children, or a whole branch |
| `show-category-tool` | Chain, children, filed counts |
| `create-category-tool` | A category, or a new tree |
| `update-category-tool` | Labels, order, or move a branch |
| `delete-category-tool` | Delete a leaf category |
| `list-owner-types-tool` | Owner types and their chain rules |
| `show-owner-type-tool` | One owner type |
| `create-owner-type-tool` | Define a kind of owner and where it may sit |
| `update-owner-type-tool` | Labels and rules |
| `delete-owner-type-tool` | Delete an unused owner type |
| `list-owners-tool` | By type, parent, or everything under an owner |
| `show-owner-tool` | Chain, children, product counts |
| `create-owner-tool` | Create an owner under a parent, enabled or not |
| `update-owner-tool` | Labels, enabled, external ids, flags, or move with everything beneath |
| `delete-owner-tool` | Delete an owner nothing depends on |
| `list-flags-tool` | Flag definitions in display order. Cursor paginated. |
| `show-flag-tool` | One flag |
| `create-flag-tool` | Define a flag and the kinds of record it applies to |
| `update-flag-tool` | Labels, `applies_to`, sort order |
| `delete-flag-tool` | Delete a flag no record carries |
| `start-import-tool` | Import products from an asset or URL as an Impex run; not offered while `showroom.transfers.enabled` is `false` |
| `start-export-tool` | Export products matching a search to a file asset as an Impex run; not offered while `showroom.transfers.enabled` is `false` |
| `show-catalog-stats-tool` | The catalog at a glance: products per status and published, completeness per channel and locale, the review queue, the 8 newest versions; the payload of `GET /showroom/stats` |
| `search-catalog-tool` | Search products, assets, categories, owners, families, attributes and attribute groups at once (`q`, `type`, `limit`), only the types the caller may list; the payload of `GET /showroom/search` |

Records are addressed by code: `group`, `attribute`, `option`, `family`, `family_variant`, `product_model`, `owner_type`, `category`, `asset`, `locale`, `channel` and `flag` arguments take codes. `show-product-tool`, `show-product-model-tool` and `list-products-tool` take `scope` and `locales` to return one channel's values. Catalog rule violations come back as errors with a message an agent can act on.

Products and owners are addressed by their lookup key: the `product` argument of the show, update, delete, transition, versions and revert tools, and the `owner` argument of the owner show, update and delete tools, take the record's ULID `id`, or its slug when `showroom.lookup.products` or `showroom.lookup.owners` is `slug`. Those tools also take an optional `by` (`id` or `slug`) that picks the key for one call; any other `by` is a validation error. An identifier or owner code is never a lookup key, so pass the `id` from a list or create result. Arguments that reference other records (`parent`, `owner` on a product, association targets, filters) still take identifiers and codes. See [Looking up a product](04-products.md#looking-up-a-product).

The product and owner tools return `slug`, `external_ids` (a `{source: id}` map, `{}` when empty), `external_ids_synced_at` (a `{source: ISO-8601 timestamp|null}` map of when each source last synced its id), `flags` and `effective_flags`. The create and update tools take `external_ids` and `flags`. A flag change needs the `assign` ability, and `slug`, `effective_flags` and `external_ids_synced_at` are refused as read-only. See [Flags](14-flags.md).

The catalog is `ShowroomServer::TOOLS`; Keen's `list-showroom-history-tool` joins it on the server while Showroom audits and `showroom.keen.history.mcp` is on.

`list-products-tool`'s `updated_since` (an ISO 8601 moment) keeps products where anything they show changed at or after it, inherited changes included; see [Search](05-search.md#changed-since).

## Vendor webhooks

Product webhooks ([Import, export and feeds](12-impex.md#product-webhooks)) have no Showroom tools: subscribers, subscriptions and deliveries belong to Impex, and are managed with the Impex MCP server's tools — `list-streams-tool` (the `showroom.products` stream and its topics), `list-subscribers-tool`, `create-subscriber-tool`, `list-subscriptions-tool`, `show-subscription-tool`, `create-subscription-tool`, `update-subscription-tool`, `delete-subscription-tool`, `update-subscription-subjects-tool`, `export-subscription-tool`, `ping-subscription-tool`, `list-subscription-events-tool` and `list-deliveries-tool` (`RefactorCircus\Impex\Mcp\ImpexServer::TOOLS`).

## Cortex

When `refactor-circus/cortex` is installed, Cortex offers Showroom's MCP server and tools itself; Showroom registers nothing with it. Cortex reads the `showroom.cortex.*` keys: the server is offered under `showroom.cortex.server`, and the tools join its tool registry, tagged `showroom` (Keen's `list-showroom-history-tool` is not among them: it lives only on Showroom's own server); `showroom.cortex.tools` limits them to the names it lists, and `null` offers all. Cortex can then serve published overrides of the server instructions and of each tool's description. Set `showroom.cortex.enabled` to `false` to keep Showroom out of Cortex.

```php
'cortex' => [
    'enabled' => true,
    'server' => 'showroom',
    'tools' => ['list-attributes-tool', 'show-attribute-tool'], // or null for all
],
```
