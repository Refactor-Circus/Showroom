<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Support\Authorization;

use RefactorCircus\Keystone\Authorization\Abilities;

/**
 * The abilities Showroom's bundled policies check, declared in Keystone's
 * `Abilities` registry from `ShowroomServiceProvider::boot()`, so a role
 * store (refactor-circus/guardian) can list, seed and grant them. Without a
 * role store Keystone asks the host's Gate, so an application defines them
 * there (`Gate::define()` or `Gate::before()`).
 *
 * Names are `showroom.{resource}.{action}`. Records that belong to another
 * (associations, versions, completeness scores, external ids, the searchable
 * product) have no abilities of their own: their policies defer to the
 * record they belong to.
 *
 * `grantTo` names the default roles a role store may seed with each
 * ability: `admin` gets every ability (Showroom has no purge, secrets or
 * install-wide switches to hold back), and `member` gets `view` on every
 * catalog record, so an ordinary user can browse the catalog but not change
 * it, import, export, review, publish, read the settings or the history.
 */
final class ShowroomAbilities
{
    /**
     * Every ability Showroom declares, with its description.
     *
     * @var array<string, string>
     */
    public const array ABILITIES = [
        'showroom.products.view' => 'View products, their versions and completeness, and the catalog figures.',
        'showroom.products.create' => 'Create products.',
        'showroom.products.update' => 'Edit products, their values, associations and assets, submit, archive, restore and revert them.',
        'showroom.products.delete' => 'Delete products.',
        'showroom.products.review' => 'Approve or reject products in review.',
        'showroom.products.publish' => 'Publish and unpublish products.',
        'showroom.products.import' => 'Import products from a file.',
        'showroom.products.export' => 'Export products to a file.',
        'showroom.product-models.view' => 'View product models.',
        'showroom.product-models.create' => 'Create product models.',
        'showroom.product-models.update' => 'Edit product models and their associations.',
        'showroom.product-models.delete' => 'Delete product models.',
        'showroom.families.view' => 'View families.',
        'showroom.families.create' => 'Create families.',
        'showroom.families.update' => 'Edit families.',
        'showroom.families.delete' => 'Delete families.',
        'showroom.family-variants.view' => 'View family variants.',
        'showroom.family-variants.create' => 'Create family variants.',
        'showroom.family-variants.update' => 'Edit family variants.',
        'showroom.family-variants.delete' => 'Delete family variants.',
        'showroom.attributes.view' => 'View attributes.',
        'showroom.attributes.create' => 'Create attributes.',
        'showroom.attributes.update' => 'Edit attributes.',
        'showroom.attributes.delete' => 'Delete attributes.',
        'showroom.attribute-groups.view' => 'View attribute groups.',
        'showroom.attribute-groups.create' => 'Create attribute groups.',
        'showroom.attribute-groups.update' => 'Edit attribute groups.',
        'showroom.attribute-groups.delete' => 'Delete attribute groups.',
        'showroom.attribute-options.view' => 'View the options of select attributes.',
        'showroom.attribute-options.create' => 'Add options to select attributes.',
        'showroom.attribute-options.update' => 'Edit attribute options.',
        'showroom.attribute-options.delete' => 'Delete attribute options.',
        'showroom.association-types.view' => 'View association types.',
        'showroom.association-types.create' => 'Create association types.',
        'showroom.association-types.update' => 'Edit association types.',
        'showroom.association-types.delete' => 'Delete association types.',
        'showroom.categories.view' => 'View categories.',
        'showroom.categories.create' => 'Create categories.',
        'showroom.categories.update' => 'Edit and move categories.',
        'showroom.categories.delete' => 'Delete categories.',
        'showroom.channels.view' => 'View channels.',
        'showroom.channels.create' => 'Create channels.',
        'showroom.channels.update' => 'Edit channels.',
        'showroom.channels.delete' => 'Delete channels.',
        'showroom.locales.view' => 'View locales.',
        'showroom.locales.create' => 'Create locales.',
        'showroom.locales.update' => 'Edit locales.',
        'showroom.locales.delete' => 'Delete locales.',
        'showroom.owners.view' => 'View owners.',
        'showroom.owners.create' => 'Create owners.',
        'showroom.owners.update' => 'Edit owners.',
        'showroom.owners.delete' => 'Delete owners.',
        'showroom.owner-types.view' => 'View owner types.',
        'showroom.owner-types.create' => 'Create owner types.',
        'showroom.owner-types.update' => 'Edit owner types.',
        'showroom.owner-types.delete' => 'Delete owner types.',
        'showroom.flags.view' => 'View flags.',
        'showroom.flags.create' => 'Create flags.',
        'showroom.flags.update' => 'Edit flags.',
        'showroom.flags.delete' => 'Delete flags.',
        'showroom.flags.assign' => 'Change which flags a product or owner carries.',
        'showroom.assets.view' => 'View assets.',
        'showroom.assets.create' => 'Upload assets.',
        'showroom.assets.update' => 'Edit assets and link them to records.',
        'showroom.assets.delete' => 'Delete assets.',
        'showroom.settings.view' => "Read how Showroom's API and MCP server are set up.",
        'showroom.history.view' => "Read Showroom's history in the audit log.",
    ];

    /**
     * Define every Showroom ability in the registry.
     */
    public static function define(Abilities $abilities): void
    {
        foreach (self::ABILITIES as $ability => $description) {
            $abilities->define($ability, $description, self::grantTo($ability));
        }
    }

    /**
     * The default roles an ability is granted to: `admin` always, `member`
     * for viewing catalog records.
     *
     * @return array<int, string>
     */
    public static function grantTo(string $ability): array
    {
        $browses = str_ends_with($ability, '.view') && ! in_array($ability, ['showroom.settings.view', 'showroom.history.view'], true);

        return $browses ? ['admin', 'member'] : ['admin'];
    }
}
