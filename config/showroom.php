<?php

declare(strict_types=1);

use RefactorCircus\Showroom\Domains\Asset\Events\AssetAttachedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetDetachedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use RefactorCircus\Showroom\Domains\Asset\Policies\AssetPolicy;
use RefactorCircus\Showroom\Domains\Association\Events\AssociationTypeCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Association\Events\AssociationTypeDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Association\Events\AssociationTypeUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Association\Models\AssociationModel;
use RefactorCircus\Showroom\Domains\Association\Models\AssociationTypeModel;
use RefactorCircus\Showroom\Domains\Association\Policies\AssociationPolicy;
use RefactorCircus\Showroom\Domains\Association\Policies\AssociationTypePolicy;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeGroupCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeGroupDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeGroupUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeOptionCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeOptionDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeOptionUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeGroupModel;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeOptionModel;
use RefactorCircus\Showroom\Domains\Attribute\Policies\AttributeGroupPolicy;
use RefactorCircus\Showroom\Domains\Attribute\Policies\AttributeOptionPolicy;
use RefactorCircus\Showroom\Domains\Attribute\Policies\AttributePolicy;
use RefactorCircus\Showroom\Domains\Catalog\Events\CatalogSearchedActionEvent;
use RefactorCircus\Showroom\Domains\Category\Events\CategoryCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Category\Events\CategoryDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Category\Events\CategoryUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Category\Models\CategoryModel;
use RefactorCircus\Showroom\Domains\Category\Policies\CategoryPolicy;
use RefactorCircus\Showroom\Domains\Channel\Events\ChannelCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\ChannelDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\ChannelUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Models\ChannelModel;
use RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel;
use RefactorCircus\Showroom\Domains\Channel\Policies\ChannelPolicy;
use RefactorCircus\Showroom\Domains\Channel\Policies\LocalePolicy;
use RefactorCircus\Showroom\Domains\ExternalId\Models\ExternalIdModel;
use RefactorCircus\Showroom\Domains\ExternalId\Policies\ExternalIdPolicy;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyModel;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyVariantModel;
use RefactorCircus\Showroom\Domains\Family\Policies\FamilyPolicy;
use RefactorCircus\Showroom\Domains\Family\Policies\FamilyVariantPolicy;
use RefactorCircus\Showroom\Domains\Flag\Events\FlagCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Events\FlagDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Events\FlagUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Models\FlagModel;
use RefactorCircus\Showroom\Domains\Flag\Policies\FlagPolicy;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerTypeCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerTypeDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerTypeUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerModel;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerTypeModel;
use RefactorCircus\Showroom\Domains\Owner\Policies\OwnerPolicy;
use RefactorCircus\Showroom\Domains\Owner\Policies\OwnerTypePolicy;
use RefactorCircus\Showroom\Domains\Product\Events\ProductCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Product\Events\ProductDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Product\Events\ProductUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Product\Models\ProductModel;
use RefactorCircus\Showroom\Domains\Product\Policies\ProductPolicy;
use RefactorCircus\Showroom\Domains\ProductModel\Events\ProductModelCreatedActionEvent;
use RefactorCircus\Showroom\Domains\ProductModel\Events\ProductModelDeletedActionEvent;
use RefactorCircus\Showroom\Domains\ProductModel\Events\ProductModelUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\ProductModel\Models\ProductModelModel;
use RefactorCircus\Showroom\Domains\ProductModel\Policies\ProductModelPolicy;
use RefactorCircus\Showroom\Domains\Search\Models\SearchableProductModel;
use RefactorCircus\Showroom\Domains\Search\Policies\SearchableProductPolicy;
use RefactorCircus\Showroom\Domains\Transfer\Events\ExportStartedActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Events\ImportStartedActionEvent;
use RefactorCircus\Showroom\Domains\Workflow\Events\ProductRevertedActionEvent;
use RefactorCircus\Showroom\Domains\Workflow\Events\ProductTransitionedActionEvent;
use RefactorCircus\Showroom\Domains\Workflow\Models\CompletenessModel;
use RefactorCircus\Showroom\Domains\Workflow\Models\VersionModel;
use RefactorCircus\Showroom\Domains\Workflow\Policies\CompletenessPolicy;
use RefactorCircus\Showroom\Domains\Workflow\Policies\VersionPolicy;
use RefactorCircus\Showroom\Impex\Webhooks\ProductStream;

return [

    /*
    |--------------------------------------------------------------------------
    | HTTP API Routes
    |--------------------------------------------------------------------------
    |
    | Showroom's JSON API: every operation on the catalog, over HTTP. A front
    | end built on the API, such as an admin UI, calls them.
    |
    | enabled:    On by default (SHOWROOM_ROUTES_ENABLED). Set it to false to
    |             register no route at all.
    | prefix:     The URL prefix every route sits under.
    | middleware: The middleware every route runs behind, as a list of
    |             strings; any other value (a single string such as 'api'
    |             included) falls back to ['api', 'auth:api']. The
    |             history route runs behind the same list. By default
    |             ['api', 'auth:api']: callers sign in through Laravel
    |             Passport (run `php artisan passport:install`, give the
    |             `api` guard the `passport` driver in config/auth.php and
    |             add HasApiTokens to your user model). A page that runs
    |             Passport's CreateFreshApiToken signs its browser calls in
    |             with the `laravel_token` cookie; other callers send a
    |             Passport access token. To keep another guard, replace it,
    |             e.g. ['api', 'auth:sanctum']. Always keep an authentication
    |             middleware: these routes change the catalog every product
    |             depends on, and what a signed-in caller may then do is
    |             decided by the policies and the showroom.* permissions (see
    |             Authorization below).
    |
    */

    'routes' => [
        'enabled' => filter_var(env('SHOWROOM_ROUTES_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'prefix' => 'showroom',
        'middleware' => ['api', 'auth:api'],
    ],

    /*
    |--------------------------------------------------------------------------
    | MCP Server
    |--------------------------------------------------------------------------
    |
    | The same operations as the JSON API, as MCP tools for agents, served
    | over HTTP, locally over stdio, or both. Both surfaces call one Action,
    | so they cannot drift.
    |
    | web.enabled:     On by default (SHOWROOM_MCP_WEB_ENABLED): the server
    |                  answers at web.route.
    | web.middleware:  ['api', 'auth:api'] by default, Passport's guard, as for
    |                  the JSON API. Replace it to keep another guard, e.g.
    |                  ['api', 'auth:sanctum']. Always keep an authentication
    |                  middleware.
    | local.enabled:   On only when APP_ENV is `local`
    |                  (SHOWROOM_MCP_LOCAL_ENABLED): run it with
    |                  `php artisan mcp:start showroom`. It runs as no user,
    |                  so keep it to local development.
    |
    */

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

    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    |
    | Whether the JSON API, the MCP tools and the UI built on them check
    | Showroom's policies and permissions (showroom.{resource}.{action},
    | such as showroom.products.view).
    |
    | enabled: On by default (SHOWROOM_AUTHORIZATION_ENABLED). Every call
    |          acts as the signed-in user and is checked against the
    |          policies below. Off, every signed-in caller may do everything
    |          to every record; the route middleware still requires a
    |          sign-in. Turn it off only for trusted server-to-server use.
    |
    */

    'authorization' => [
        'enabled' => filter_var(env('SHOWROOM_AUTHORIZATION_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    /*
    |--------------------------------------------------------------------------
    | Policies
    |--------------------------------------------------------------------------
    |
    | The policy the Gate uses for each Showroom model. The bundled policies
    | ask Showroom's named abilities, `showroom.{resource}.{action}` (such as
    | `showroom.products.view` or `showroom.products.update`), of the role
    | store (refactor-circus/guardian) or, without one, the app's Gate, where
    | an ability nobody defines is denied. Point a model at a class of your
    | own (extending the bundled one, or not) to decide differently.
    |
    | Records that belong to another follow its policy: an association its
    | source product or product model, a version and a completeness score
    | their product, an external id its product or owner (`view` for
    | reading, `update` for changing), and the searchable product Scout
    | indexes the product policy. Every model has an entry; remove one to
    | leave that model without a policy.
    |
    | FlagPolicy also has an `assign` ability (`showroom.flags.assign`): who
    | may change which flags a product or owner carries. It is checked on top of `update` on the
    | record, and only when its flags change. Flags such as `restricted`
    | carry down whole owner trees, so restrict `assign` to the people who
    | set commercial terms.
    |
    */

    'policies' => [
        AttributeGroupModel::class => AttributeGroupPolicy::class,
        AttributeModel::class => AttributePolicy::class,
        AttributeOptionModel::class => AttributeOptionPolicy::class,
        FamilyModel::class => FamilyPolicy::class,
        FamilyVariantModel::class => FamilyVariantPolicy::class,
        ProductModelModel::class => ProductModelPolicy::class,
        ProductModel::class => ProductPolicy::class,
        OwnerTypeModel::class => OwnerTypePolicy::class,
        OwnerModel::class => OwnerPolicy::class,
        ExternalIdModel::class => ExternalIdPolicy::class,
        FlagModel::class => FlagPolicy::class,
        CategoryModel::class => CategoryPolicy::class,
        AssetModel::class => AssetPolicy::class,
        LocaleModel::class => LocalePolicy::class,
        ChannelModel::class => ChannelPolicy::class,
        AssociationTypeModel::class => AssociationTypePolicy::class,
        AssociationModel::class => AssociationPolicy::class,
        VersionModel::class => VersionPolicy::class,
        CompletenessModel::class => CompletenessPolicy::class,
        SearchableProductModel::class => SearchableProductPolicy::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit
    |--------------------------------------------------------------------------
    |
    | Showroom keeps no audit log of its own. refactor-circus/keen, which
    | Showroom requires, records every change Showroom makes, and Showroom
    | serves that history through Keen: the `GET /showroom/history` route
    | (`showroom.history.index`, behind the route middleware above) and the
    | `list-showroom-history-tool` MCP tool. Reading it takes
    | `showroom.history.view`, and `view` on the record asked about.
    |
    | enabled:             On by default (SHOWROOM_AUDIT_ENABLED). Set it to
    |                      false to keep Showroom out of the audit log: Keen
    |                      records nothing of Showroom's, the history route
    |                      answers 404 and the history tool is not offered.
    | keen.history.routes: Whether Showroom registers its history route. On
    |                      by default (SHOWROOM_KEEN_HISTORY_ROUTES); only
    |                      the boolean true serves it. Re-run `route:cache`
    |                      after changing it.
    | keen.history.mcp:    Whether the MCP server offers the history tool. On
    |                      by default (SHOWROOM_KEEN_HISTORY_MCP); only the
    |                      boolean true offers it.
    |
    | With Laravel Pennant, `audit.enabled` is only the starting value of the
    | `showroom.keen` flag, which then decides, for everyone.
    |
    */

    'audit' => [
        'enabled' => filter_var(env('SHOWROOM_AUDIT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    'keen' => [
        'history' => [
            'routes' => filter_var(env('SHOWROOM_KEEN_HISTORY_ROUTES', true), FILTER_VALIDATE_BOOLEAN),
            'mcp' => filter_var(env('SHOWROOM_KEEN_HISTORY_MCP', true), FILTER_VALIDATE_BOOLEAN),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Spotlight
    |--------------------------------------------------------------------------
    |
    | refactor-circus/spotlight, the suite's analytics, tracks these events
    | for signed-in users when it is installed. Without it, nothing reads
    | this section.
    |
    | enabled: On by default (SHOWROOM_SPOTLIGHT_ENABLED). With Laravel Pennant
    |          this is only the starting value of `showroom.spotlight`.
    | events:  The events to track, by class, and the name of each in your
    |          analytics. Each stores the keys of its models and its enums,
    |          numbers and booleans, never text. Remove a line to stop
    |          tracking it, or add any other event of Showroom's, such as a
    |          failed one (`...FailedActionEvent`). `spotlight.events` in
    |          Spotlight's own config wins over this list.
    |
    */

    'spotlight' => [
        'enabled' => filter_var(env('SHOWROOM_SPOTLIGHT_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'events' => [
            CatalogSearchedActionEvent::class => 'Showroom Catalog Searched',
            ProductCreatedActionEvent::class => 'Product Created',
            ProductUpdatedActionEvent::class => 'Product Updated',
            ProductDeletedActionEvent::class => 'Product Deleted',
            ProductRevertedActionEvent::class => 'Product Reverted',
            ProductTransitionedActionEvent::class => 'Product Transitioned',
            ProductModelCreatedActionEvent::class => 'Product Model Created',
            ProductModelUpdatedActionEvent::class => 'Product Model Updated',
            ProductModelDeletedActionEvent::class => 'Product Model Deleted',
            AssetCreatedActionEvent::class => 'Asset Created',
            AssetUpdatedActionEvent::class => 'Asset Updated',
            AssetDeletedActionEvent::class => 'Asset Deleted',
            AssetAttachedActionEvent::class => 'Asset Attached',
            AssetDetachedActionEvent::class => 'Asset Detached',
            CategoryCreatedActionEvent::class => 'Category Created',
            CategoryUpdatedActionEvent::class => 'Category Updated',
            CategoryDeletedActionEvent::class => 'Category Deleted',
            AttributeCreatedActionEvent::class => 'Attribute Created',
            AttributeUpdatedActionEvent::class => 'Attribute Updated',
            AttributeDeletedActionEvent::class => 'Attribute Deleted',
            AttributeGroupCreatedActionEvent::class => 'Attribute Group Created',
            AttributeGroupUpdatedActionEvent::class => 'Attribute Group Updated',
            AttributeGroupDeletedActionEvent::class => 'Attribute Group Deleted',
            AttributeOptionCreatedActionEvent::class => 'Attribute Option Created',
            AttributeOptionUpdatedActionEvent::class => 'Attribute Option Updated',
            AttributeOptionDeletedActionEvent::class => 'Attribute Option Deleted',
            FamilyCreatedActionEvent::class => 'Family Created',
            FamilyUpdatedActionEvent::class => 'Family Updated',
            FamilyDeletedActionEvent::class => 'Family Deleted',
            FamilyVariantCreatedActionEvent::class => 'Family Variant Created',
            FamilyVariantUpdatedActionEvent::class => 'Family Variant Updated',
            FamilyVariantDeletedActionEvent::class => 'Family Variant Deleted',
            AssociationTypeCreatedActionEvent::class => 'Association Type Created',
            AssociationTypeUpdatedActionEvent::class => 'Association Type Updated',
            AssociationTypeDeletedActionEvent::class => 'Association Type Deleted',
            ChannelCreatedActionEvent::class => 'Showroom Channel Created',
            ChannelUpdatedActionEvent::class => 'Showroom Channel Updated',
            ChannelDeletedActionEvent::class => 'Showroom Channel Deleted',
            LocaleCreatedActionEvent::class => 'Locale Created',
            LocaleUpdatedActionEvent::class => 'Locale Updated',
            LocaleDeletedActionEvent::class => 'Locale Deleted',
            FlagCreatedActionEvent::class => 'Product Flag Created',
            FlagUpdatedActionEvent::class => 'Product Flag Updated',
            FlagDeletedActionEvent::class => 'Product Flag Deleted',
            OwnerCreatedActionEvent::class => 'Owner Created',
            OwnerUpdatedActionEvent::class => 'Owner Updated',
            OwnerDeletedActionEvent::class => 'Owner Deleted',
            OwnerTypeCreatedActionEvent::class => 'Owner Type Created',
            OwnerTypeUpdatedActionEvent::class => 'Owner Type Updated',
            OwnerTypeDeletedActionEvent::class => 'Owner Type Deleted',
            ExportStartedActionEvent::class => 'Export Started',
            ImportStartedActionEvent::class => 'Import Started',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cortex
    |--------------------------------------------------------------------------
    |
    | When refactor-circus/cortex is installed, Cortex offers Showroom's MCP
    | server and tools itself: Showroom registers nothing with it. Its
    | instructions and tool descriptions can be overridden in Cortex, and
    | Cortex agents can manage the catalog with the tools.
    |
    | enabled: On by default (SHOWROOM_CORTEX_ENABLED). Set it to false to
    |          keep Showroom out of Cortex. It does nothing without Cortex
    |          installed.
    | tools:   null offers every tool; a list of tool names, such as
    |          ['list-attributes-tool', 'show-attribute-tool'], offers only
    |          those.
    |
    */

    'cortex' => [
        'enabled' => filter_var(env('SHOWROOM_CORTEX_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'server' => 'showroom',
        'tools' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tables
    |--------------------------------------------------------------------------
    |
    | The table each of Showroom's records is stored in. Set these before
    | running the migrations: the migrations, models, validation rules, the
    | database search engine and the webhook queries all read them. A
    | published config that lists only some keeps the defaults for the rest.
    |
    */

    'tables' => [
        'attribute_groups' => 'showroom_attribute_groups',
        'attributes' => 'showroom_attributes',
        'attribute_options' => 'showroom_attribute_options',
        'families' => 'showroom_families',
        'family_attributes' => 'showroom_family_attributes',
        'family_variants' => 'showroom_family_variants',
        'family_variant_attributes' => 'showroom_family_variant_attributes',
        'product_models' => 'showroom_product_models',
        'products' => 'showroom_products',
        'product_unique_values' => 'showroom_product_unique_values',
        'owner_types' => 'showroom_owner_types',
        'owner_type_parents' => 'showroom_owner_type_parents',
        'owners' => 'showroom_owners',
        'external_ids' => 'showroom_external_ids',
        'flags' => 'showroom_flags',
        'flag_assignments' => 'showroom_flag_assignments',
        'categories' => 'showroom_categories',
        'category_product' => 'showroom_category_product',
        'category_product_model' => 'showroom_category_product_model',
        'assets' => 'showroom_assets',
        'asset_links' => 'showroom_asset_links',
        'locales' => 'showroom_locales',
        'channels' => 'showroom_channels',
        'channel_locale' => 'showroom_channel_locale',
        'association_types' => 'showroom_association_types',
        'associations' => 'showroom_associations',
        'product_completeness' => 'showroom_product_completeness',
        'versions' => 'showroom_versions',
    ],

    /*
    |--------------------------------------------------------------------------
    | Stats
    |--------------------------------------------------------------------------
    |
    | `cache_seconds`: how long GET {prefix}/stats keeps its completeness
    | figures, which read every stored score. 0 reads them fresh.
    |
    */

    'stats' => ['cache_seconds' => 60],

    /*
    |--------------------------------------------------------------------------
    | Workflow
    |--------------------------------------------------------------------------
    |
    | Products move draft → in review → approved, and `publish` makes the
    | current version the one storefronts read.
    |
    | - `require_approval`: publish only approved products. Off, any product
    |   but an archived one can be published directly.
    | - `require_complete`: submit for review only products 100% complete on
    |   every channel and locale.
    |
    */

    'workflow' => [
        'require_approval' => true,
        'require_complete' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    |
    | - `identifier_pattern`: the regular expression every new product
    |   identifier (its SKU) must match, on top of being unique and at most
    |   191 characters. The default takes real SKUs, spaces and `/`
    |   included (`83AL-IC/40 4 RED ALUM`), and refuses an empty identifier,
    |   leading or trailing whitespace and control characters. Set a
    |   stricter pattern to hold SKUs to your own format; creating a product
    |   that does not match then fails validation at `identifier`. A pattern
    |   that does not compile throws, naming this key. Identifiers are never
    |   part of a URL, so any character the pattern allows is safe.
    |
    */

    'products' => [
        'identifier_pattern' => '/^[^\s\p{C}](?:[^\p{C}]{0,189}[^\s\p{C}])?$/uD',
    ],

    /*
    |--------------------------------------------------------------------------
    | Record Lookup
    |--------------------------------------------------------------------------
    |
    | The key products and owners are found by in API and dashboard URLs,
    | MCP tool arguments and the show, update, delete, transition, versions
    | and revert actions. Each is "id" (the ULID, the default) or "slug".
    | A single call can pick the other key with `?by=` over HTTP or a `by`
    | tool argument. An identifier or owner code is never a lookup key; it
    | stays an input reference (`parent`, `owner`, filters). Any other value
    | throws when the app boots.
    |
    | "id" reveals nothing about the record; "slug" makes URLs readable but
    | derives them from the identifier, owner label or code.
    |
    */

    'lookup' => [
        'products' => 'id',
        'owners' => 'id',
    ],

    /*
    |--------------------------------------------------------------------------
    | Transfers
    |--------------------------------------------------------------------------
    |
    | Imports, exports, feeds and product webhooks, which run through
    | refactor-circus/impex (see Impex below).
    |
    | enabled: On by default (SHOWROOM_TRANSFERS_ENABLED). Set it to false to
    |          switch them all off: the import and export routes and MCP
    |          tools are not offered, no flow or webhook stream is
    |          registered with Impex, and starting a run from code throws
    |          TransfersDisabledException (501). A config published from
    |          Showroom 2 with `impex.enabled` false keeps them off too;
    |          move that setting here.
    |
    */

    'transfers' => [
        'enabled' => filter_var(env('SHOWROOM_TRANSFERS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    ],

    /*
    |--------------------------------------------------------------------------
    | Import, Export and Feeds (Impex)
    |--------------------------------------------------------------------------
    |
    | refactor-circus/impex, which Showroom requires, runs Showroom's flows:
    | `showroom:import-products`, `showroom:upsert-products`,
    | `showroom:export-products`, and `showroom:feed:{name}` for each feed.
    | They are registered while `transfers.enabled` above is on; that is the
    | switch, and this section only tunes them.
    |
    | - `chunk`, `allow_failures` (a share, 0.02 = 2%), `tries`: how imports
    |   batch, how many rows may fail before the run fails, retries per row.
    |   By default every row may fail: the run completes and reports how many
    |   did, with each failed row's reason kept by Impex.
    | - `export_page_size`, `export_path`: how exports are paged and where
    |   their files go (on the media disk).
    | - `feeds`: syndication feeds, each a channel's published products:
    |   'google' => ['channel' => 'ecommerce', 'format' => 'jsonl',
    |                'url' => 'https://…', 'ledger_channel' => 'google-feed'],
    |   Schedule one with Impex: 'schedule' => ['showroom:feed:google' => '0 3 * * *'].
    |   Or name an outbound Impex channel with 'deliver_through' => 'google-sftp'
    |   to send the file the channel's way: its transport, signing and headers.
    |
    */

    'impex' => [
        'chunk' => 500,
        'allow_failures' => 1.0,
        'tries' => 1,
        'export_page_size' => 500,
        'export_path' => 'showroom/exports',
        'feeds' => [],

        /*
        | Product webhooks: published products as an Impex stream, so vendors
        | subscribe to the products and topics they want and are pushed
        | changes (or pull them from a feed) instead of polling the API.
        | Subscribers, endpoints and deliveries are managed through Impex.
        |
        | - `enabled`: off until someone subscribes; once on, every product
        |   write is compared with what subscribers last saw.
        | - `stream`: the stream's key. `stream_class` swaps the stream.
        | - `topics`: what a subscriber picks from, in a fixed order — append
        |   new ones, never reorder or remove one. A topic claims attribute
        |   values by `types` or attribute `groups`, product `fields`, and
        |   linked `assets`; the `default` topic takes the rest.
        | - `formatters`: extra payload formats, name => Formatter class,
        |   beside thin, slice and full.
        */

        'webhooks' => [
            'enabled' => false,
            'stream' => 'showroom.products',
            'stream_class' => ProductStream::class,
            'topics' => [
                'content' => ['default' => true],
                'pricing' => ['types' => ['price']],
                'assets' => ['assets' => true],
                'resources' => ['groups' => []],
                'catalog' => ['fields' => ['family', 'parent', 'owner', 'enabled', 'categories', 'associations', 'quantified_associations']],
            ],
            'formatters' => [],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Media
    |--------------------------------------------------------------------------
    |
    | Where asset files live. Any Laravel filesystem disk works; use S3 (or
    | another object store) on Vapor or Lambda, where the local disk does not
    | outlive the request. Files are streamed, never held whole in memory.
    |
    | - `disk`: a disk from config/filesystems.php; null for the default.
    | - `path`: the folder assets are written under.
    | - `max_kilobytes`: the largest file accepted.
    | - `mime_types`: allowed MIME types, or null for any.
    | - `temporary_urls`: minutes a signed URL lasts, for private buckets;
    |   null serves plain URLs.
    | - `delete_files`: whether deleting an asset deletes its file.
    | - `download_timeout`: seconds allowed to fetch an asset from a URL.
    |
    */

    'media' => [
        'disk' => null,
        'path' => 'showroom/assets',
        'max_kilobytes' => 51200,
        'mime_types' => null,
        'temporary_urls' => null,
        'delete_files' => true,
        'download_timeout' => 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | Product Search
    |--------------------------------------------------------------------------
    |
    | Where products are searched and listed.
    |
    | - null: "scout" when laravel/scout is installed, "database" otherwise.
    | - "database": no extra service; reads the products table. Fine for
    |   thousands of products.
    | - "scout": whichever Laravel Scout engine `scout.driver` names —
    |   Meilisearch, Typesense, Algolia, or a community driver such as one
    |   for Elasticsearch.
    | - or the class name of your own RefactorCircus\Showroom\Domains\Search\Contracts\SearchEngine.
    |
    | Writes are synced to the index by a queued job after each commit.
    | Rebuild it with `php artisan showroom:search:reindex`.
    |
    */

    'search' => [
        'engine' => null,

        'queue' => [
            'connection' => null,
            'queue' => null,
        ],

        'scout' => [
            'index' => 'showroom_products',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | Page sizes for every listing, over HTTP, MCP and the dashboard. Callers
    | may ask for `per_page` up to the maximum.
    |
    */

    'pagination' => [
        'per_page' => 25,
        'max_per_page' => 100,
    ],

];
