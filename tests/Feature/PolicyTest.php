<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use RefactorCircus\Showroom\Domains\Asset\Policies\AssetPolicy;
use RefactorCircus\Showroom\Domains\Association\Models\AssociationModel;
use RefactorCircus\Showroom\Domains\Association\Models\AssociationTypeModel;
use RefactorCircus\Showroom\Domains\Association\Policies\AssociationPolicy;
use RefactorCircus\Showroom\Domains\Association\Policies\AssociationTypePolicy;
use RefactorCircus\Showroom\Domains\Attribute\Mcp\Tools\CreateAttributeTool;
use RefactorCircus\Showroom\Domains\Attribute\Mcp\Tools\ListAttributesTool;
use RefactorCircus\Showroom\Domains\Attribute\Mcp\Tools\ShowAttributeTool;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeGroupModel;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeOptionModel;
use RefactorCircus\Showroom\Domains\Attribute\Policies\AttributeGroupPolicy;
use RefactorCircus\Showroom\Domains\Attribute\Policies\AttributeOptionPolicy;
use RefactorCircus\Showroom\Domains\Attribute\Policies\AttributePolicy;
use RefactorCircus\Showroom\Domains\Category\Models\CategoryModel;
use RefactorCircus\Showroom\Domains\Category\Policies\CategoryPolicy;
use RefactorCircus\Showroom\Domains\Channel\Models\ChannelModel;
use RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel;
use RefactorCircus\Showroom\Domains\Channel\Policies\ChannelPolicy;
use RefactorCircus\Showroom\Domains\Channel\Policies\LocalePolicy;
use RefactorCircus\Showroom\Domains\ExternalId\Models\ExternalIdModel;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyModel;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyVariantModel;
use RefactorCircus\Showroom\Domains\Family\Policies\FamilyPolicy;
use RefactorCircus\Showroom\Domains\Family\Policies\FamilyVariantPolicy;
use RefactorCircus\Showroom\Domains\Flag\Models\FlagModel;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerModel;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerTypeModel;
use RefactorCircus\Showroom\Domains\Owner\Policies\OwnerPolicy;
use RefactorCircus\Showroom\Domains\Owner\Policies\OwnerTypePolicy;
use RefactorCircus\Showroom\Domains\Product\Models\ProductModel;
use RefactorCircus\Showroom\Domains\Product\Policies\ProductPolicy;
use RefactorCircus\Showroom\Domains\ProductModel\Models\ProductModelModel;
use RefactorCircus\Showroom\Domains\ProductModel\Policies\ProductModelPolicy;
use RefactorCircus\Showroom\Domains\Search\Models\SearchableProductModel;
use RefactorCircus\Showroom\Domains\Search\Policies\SearchableProductPolicy;
use RefactorCircus\Showroom\Domains\Transfer\Mcp\Tools\StartExportTool;
use RefactorCircus\Showroom\Domains\Transfer\Mcp\Tools\StartImportTool;
use RefactorCircus\Showroom\Domains\Workflow\Mcp\Tools\TransitionProductTool;
use RefactorCircus\Showroom\Domains\Workflow\Models\CompletenessModel;
use RefactorCircus\Showroom\Domains\Workflow\Models\VersionModel;
use RefactorCircus\Showroom\Domains\Workflow\Policies\CompletenessPolicy;
use RefactorCircus\Showroom\Domains\Workflow\Policies\VersionPolicy;
use RefactorCircus\Showroom\ShowroomServiceProvider;
use RefactorCircus\Showroom\Tests\Fixtures\Catalog;
use RefactorCircus\Showroom\Tests\Fixtures\ReadOnlyAttributePolicy;
use RefactorCircus\Showroom\Tests\Fixtures\ReadOnlyProductPolicy;
use Workbench\App\Models\User;

beforeEach(function (): void {
    config()->set('showroom.authorization.enabled', true);

    $this->ann = User::forceCreate(['name' => 'Ann', 'email' => 'ann@example.test', 'password' => 'x']);
});

/**
 * Register the policies again after a test changes `showroom.policies`, as
 * the provider does on boot.
 *
 * @param  array<class-string, class-string>  $policies
 */
function useShowroomPolicies(array $policies): void
{
    foreach ($policies as $model => $policy) {
        config()->set('showroom.policies.'.$model, $policy);
    }

    $provider = app()->getProvider(ShowroomServiceProvider::class);

    (fn () => $this->registerPolicies())->call($provider);
}

it('registers the policies from the config', function (): void {
    expect(Gate::getPolicyFor(AttributeGroupModel::class))->toBeInstanceOf(AttributeGroupPolicy::class)
        ->and(Gate::getPolicyFor(AttributeModel::class))->toBeInstanceOf(AttributePolicy::class)
        ->and(Gate::getPolicyFor(AttributeOptionModel::class))->toBeInstanceOf(AttributeOptionPolicy::class)
        ->and(Gate::getPolicyFor(FamilyModel::class))->toBeInstanceOf(FamilyPolicy::class)
        ->and(Gate::getPolicyFor(FamilyVariantModel::class))->toBeInstanceOf(FamilyVariantPolicy::class)
        ->and(Gate::getPolicyFor(ProductModelModel::class))->toBeInstanceOf(ProductModelPolicy::class)
        ->and(Gate::getPolicyFor(ProductModel::class))->toBeInstanceOf(ProductPolicy::class)
        ->and(Gate::getPolicyFor(OwnerTypeModel::class))->toBeInstanceOf(OwnerTypePolicy::class)
        ->and(Gate::getPolicyFor(OwnerModel::class))->toBeInstanceOf(OwnerPolicy::class)
        ->and(Gate::getPolicyFor(CategoryModel::class))->toBeInstanceOf(CategoryPolicy::class)
        ->and(Gate::getPolicyFor(AssetModel::class))->toBeInstanceOf(AssetPolicy::class)
        ->and(Gate::getPolicyFor(LocaleModel::class))->toBeInstanceOf(LocalePolicy::class)
        ->and(Gate::getPolicyFor(ChannelModel::class))->toBeInstanceOf(ChannelPolicy::class)
        ->and(Gate::getPolicyFor(AssociationTypeModel::class))->toBeInstanceOf(AssociationTypePolicy::class)
        ->and(Gate::getPolicyFor(AssociationModel::class))->toBeInstanceOf(AssociationPolicy::class)
        ->and(Gate::getPolicyFor(VersionModel::class))->toBeInstanceOf(VersionPolicy::class)
        ->and(Gate::getPolicyFor(CompletenessModel::class))->toBeInstanceOf(CompletenessPolicy::class)
        ->and(Gate::getPolicyFor(SearchableProductModel::class))->toBeInstanceOf(SearchableProductPolicy::class);
});

it('refuses a guest once authorization is on', function (): void {
    $this->asGuest()->getJson('/showroom/attributes')->assertUnauthorized();
    $this->postJson('/showroom/attributes', ['code' => 'color', 'type' => 'select'])->assertUnauthorized();
    mcpTool(ListAttributesTool::class)->assertHasErrors(['Unauthorized.']);
});

it('refuses a signed-in user without the abilities, and lets one with them manage the catalog', function (): void {
    $this->actingAs($this->ann);

    $this->getJson('/showroom/attributes')->assertForbidden();
    $this->postJson('/showroom/attributes', ['code' => 'color', 'type' => 'select'])->assertForbidden();
    mcpTool(ListAttributesTool::class)->assertHasErrors(['Unauthorized.']);

    grantShowroom($this->ann, 'showroom.attributes.view', 'showroom.attributes.create');

    $this->postJson('/showroom/attributes', ['code' => 'color', 'type' => 'select'])->assertCreated();
    $this->getJson('/showroom/attributes/color')->assertOk();
    mcpTool(ShowAttributeTool::class, ['attribute' => 'color'])->assertOk();
});

it('leaves the API to the route middleware while authorization is off', function (): void {
    config()->set('showroom.authorization.enabled', false);

    AttributeModel::factory()->create(['code' => 'name']);

    $this->getJson('/showroom/attributes/name')->assertOk();
    mcpTool(ShowAttributeTool::class, ['attribute' => 'name'])->assertOk();
});

it('applies a policy swapped in through the config', function (): void {
    useShowroomPolicies([AttributeModel::class => ReadOnlyAttributePolicy::class]);

    grantShowroom($this->ann);
    $this->actingAs($this->ann);
    AttributeModel::factory()->create(['code' => 'name']);

    $this->getJson('/showroom/attributes/name')->assertOk();
    $this->postJson('/showroom/attributes', ['code' => 'color', 'type' => 'select'])->assertForbidden();
    $this->patchJson('/showroom/attributes/name', ['labels' => ['en' => 'Name']])->assertForbidden();
    $this->deleteJson('/showroom/attributes/name')->assertForbidden();
    mcpTool(CreateAttributeTool::class, ['code' => 'color', 'type' => 'select'])->assertHasErrors(['Unauthorized.']);
});

it('lets associations, versions, completeness and searchable products follow the product policy', function (): void {
    grantShowroom($this->ann);
    $this->actingAs($this->ann);
    Catalog::apparel();
    $this->postJson('/showroom/association-types', ['code' => 'cross_sell'])->assertCreated();
    $this->postJson('/showroom/products', ['identifier' => 'CAP'])->assertCreated();
    $id = $this->postJson('/showroom/products', ['identifier' => 'TEE', 'family' => 'shirts', 'associations' => ['cross_sell' => ['products' => ['CAP']]]])->assertCreated()->json('data.id');
    $this->postJson('/showroom/products/'.$id.'/transitions', ['transition' => 'submit'])->assertOk();

    $tee = ProductModel::query()->where('identifier', 'TEE')->sole();
    $children = [
        AssociationModel::query()->sole(),
        VersionModel::query()->where('versionable_id', $tee->id)->firstOrFail(),
        CompletenessModel::query()->where('product_id', $tee->id)->firstOrFail(),
        (new SearchableProductModel)->newFromBuilder($tee->getAttributes()),
    ];

    foreach ($children as $child) {
        expect($this->ann->can('view', $child))->toBeTrue()
            ->and($this->ann->can('update', $child))->toBeTrue();
    }

    useShowroomPolicies([ProductModel::class => ReadOnlyProductPolicy::class]);

    foreach ($children as $child) {
        expect($this->ann->can('view', $child))->toBeTrue()
            ->and($this->ann->can('update', $child))->toBeFalse()
            ->and($this->ann->can('delete', $child))->toBeFalse();
    }

    expect($this->ann->can('viewAny', SearchableProductModel::class))->toBeTrue()
        ->and($this->ann->can('create', SearchableProductModel::class))->toBeFalse();
});

it('answers each bundled policy from its showroom.{resource}.* abilities', function (string $model, string $resource): void {
    $record = new $model;
    $gate = Gate::forUser($this->ann);

    foreach (['viewAny' => $model, 'view' => $record, 'create' => $model, 'update' => $record, 'delete' => $record] as $ability => $subject) {
        expect($gate->allows($ability, $subject))->toBeFalse();
    }

    grantShowroom($this->ann, 'showroom.'.$resource.'.view');

    expect($gate->allows('viewAny', $model))->toBeTrue()
        ->and($gate->allows('view', $record))->toBeTrue()
        ->and($gate->allows('create', $model))->toBeFalse()
        ->and($gate->allows('update', $record))->toBeFalse()
        ->and($gate->allows('delete', $record))->toBeFalse();

    grantShowroom($this->ann, 'showroom.'.$resource.'.create');
    expect($gate->allows('create', $model))->toBeTrue()->and($gate->allows('update', $record))->toBeFalse();

    grantShowroom($this->ann, 'showroom.'.$resource.'.update');
    expect($gate->allows('update', $record))->toBeTrue()->and($gate->allows('delete', $record))->toBeFalse();

    grantShowroom($this->ann, 'showroom.'.$resource.'.delete');
    expect($gate->allows('delete', $record))->toBeTrue()
        ->and(Gate::forUser(null)->allows('viewAny', $model))->toBeFalse();
})->with([
    'products' => [ProductModel::class, 'products'],
    'product models' => [ProductModelModel::class, 'product-models'],
    'families' => [FamilyModel::class, 'families'],
    'family variants' => [FamilyVariantModel::class, 'family-variants'],
    'attributes' => [AttributeModel::class, 'attributes'],
    'attribute groups' => [AttributeGroupModel::class, 'attribute-groups'],
    'attribute options' => [AttributeOptionModel::class, 'attribute-options'],
    'association types' => [AssociationTypeModel::class, 'association-types'],
    'categories' => [CategoryModel::class, 'categories'],
    'channels' => [ChannelModel::class, 'channels'],
    'locales' => [LocaleModel::class, 'locales'],
    'owners' => [OwnerModel::class, 'owners'],
    'owner types' => [OwnerTypeModel::class, 'owner-types'],
    'flags' => [FlagModel::class, 'flags'],
    'assets' => [AssetModel::class, 'assets'],
]);

it('lets only showroom.flags.assign change which flags a record carries', function (): void {
    $gate = Gate::forUser($this->ann);
    grantShowroom($this->ann, 'showroom.flags.update', 'showroom.products.update');

    expect($gate->allows('assign', [FlagModel::class, new ProductModel]))->toBeFalse();

    grantShowroom($this->ann, 'showroom.flags.assign');

    expect($gate->allows('assign', [FlagModel::class, new ProductModel]))->toBeTrue();
});

it('lets records that belong to another follow it, and asks listing of the kinds they belong to', function (): void {
    $gate = Gate::forUser($this->ann);

    expect($gate->allows('viewAny', AssociationModel::class))->toBeFalse()
        ->and($gate->allows('viewAny', VersionModel::class))->toBeFalse()
        ->and($gate->allows('viewAny', CompletenessModel::class))->toBeFalse()
        ->and($gate->allows('viewAny', ExternalIdModel::class))->toBeFalse()
        ->and($gate->allows('viewAny', SearchableProductModel::class))->toBeFalse();

    grantShowroom($this->ann, 'showroom.product-models.view', 'showroom.owners.update');

    expect($gate->allows('viewAny', AssociationModel::class))->toBeTrue()
        ->and($gate->allows('create', AssociationModel::class))->toBeFalse()
        ->and($gate->allows('create', ExternalIdModel::class))->toBeTrue()
        ->and($gate->allows('viewAny', VersionModel::class))->toBeFalse()
        ->and($gate->allows('viewAny', SearchableProductModel::class))->toBeFalse();

    grantShowroom($this->ann, 'showroom.products.view');

    expect($gate->allows('viewAny', VersionModel::class))->toBeTrue()
        ->and($gate->allows('viewAny', CompletenessModel::class))->toBeTrue()
        ->and($gate->allows('viewAny', SearchableProductModel::class))->toBeTrue()
        ->and($gate->allows('create', SearchableProductModel::class))->toBeFalse();
});

it('asks the abilities of the product a child record belongs to', function (): void {
    grantShowroom($this->ann);
    $this->actingAs($this->ann);
    Catalog::apparel();
    $this->postJson('/showroom/association-types', ['code' => 'cross_sell'])->assertCreated();
    $this->postJson('/showroom/products', ['identifier' => 'CAP'])->assertCreated();
    $this->postJson('/showroom/products', ['identifier' => 'TEE', 'family' => 'shirts', 'associations' => ['cross_sell' => ['products' => ['CAP']]]])->assertCreated();
    $tee = ProductModel::query()->where('identifier', 'TEE')->sole();
    $association = AssociationModel::query()->sole();
    $version = VersionModel::query()->where('versionable_id', $tee->id)->firstOrFail();

    $bob = User::forceCreate(['name' => 'Bob', 'email' => 'bob@example.test', 'password' => 'x']);
    grantShowroom($bob, 'showroom.products.view');
    $gate = Gate::forUser($bob);

    expect($gate->allows('view', $association))->toBeTrue()
        ->and($gate->allows('update', $association))->toBeFalse()
        ->and($gate->allows('view', $version))->toBeTrue()
        ->and($gate->allows('delete', $version))->toBeFalse();
});

it('asks review, publish or update for each workflow transition', function (): void {
    $this->actingAs($this->ann);
    grantShowroom($this->ann, 'showroom.products.view', 'showroom.products.create');
    $id = $this->postJson('/showroom/products', ['identifier' => 'TEE'])->assertCreated()->json('data.id');
    $transition = fn (string $name) => $this->postJson('/showroom/products/'.$id.'/transitions', ['transition' => $name]);

    $transition('submit')->assertForbidden();
    // An unknown transition is asked as `update`, then refused by validation.
    $transition('teleport')->assertForbidden();
    mcpTool(TransitionProductTool::class, ['product' => $id, 'transition' => 'submit'])->assertHasErrors(['Unauthorized.']);

    grantShowroom($this->ann, 'showroom.products.update');
    $transition('teleport')->assertUnprocessable();
    $transition('submit')->assertOk();
    $transition('approve')->assertForbidden();
    mcpTool(TransitionProductTool::class, ['product' => $id, 'transition' => 'approve'])->assertHasErrors(['Unauthorized.']);

    grantShowroom($this->ann, 'showroom.products.review');
    $transition('approve')->assertOk();
    $transition('publish')->assertForbidden();

    grantShowroom($this->ann, 'showroom.products.publish');
    mcpTool(TransitionProductTool::class, ['product' => $id, 'transition' => 'publish'])->assertOk();
});

it('asks showroom.products.import and showroom.products.export to start a transfer', function (): void {
    $this->actingAs($this->ann);
    grantShowroom($this->ann, 'showroom.products.view', 'showroom.products.create');

    $this->postJson('/showroom/imports', [])->assertForbidden();
    $this->postJson('/showroom/exports', ['format' => 'csv'])->assertForbidden();
    mcpTool(StartImportTool::class, [])->assertHasErrors(['Unauthorized.']);
    mcpTool(StartExportTool::class, ['format' => 'csv'])->assertHasErrors(['Unauthorized.']);

    grantShowroom($this->ann, 'showroom.products.import', 'showroom.products.export');

    $this->postJson('/showroom/imports', [])->assertUnprocessable();
    $this->postJson('/showroom/exports', ['format' => 'csv'])->assertAccepted();
});

it('asks showroom.history.view to read the history', function (): void {
    $this->actingAs($this->ann);
    grantShowroom($this->ann, 'showroom.products.view');

    $this->getJson('/showroom/history')->assertForbidden();

    grantShowroom($this->ann, 'showroom.history.view');

    // Allowed, then answered 404: no audit log is installed here.
    $this->getJson('/showroom/history')->assertNotFound();
});
