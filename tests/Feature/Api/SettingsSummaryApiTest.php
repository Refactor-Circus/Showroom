<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Gate;
use Workbench\App\Models\User;

it('answers the settings summary', function (): void {
    config()->set('showroom.pagination.per_page', '40');

    $this->getJson(route('showroom.settings-summary.show'))
        ->assertOk()
        ->assertExactJson(['data' => [
            'authorization' => false,
            'routes' => ['enabled' => true, 'prefix' => 'showroom', 'middleware' => ['api', 'auth:api']],
            'mcp' => [
                'web' => ['enabled' => true, 'route' => 'mcp/showroom', 'middleware' => ['api', 'auth:api']],
                'local' => ['enabled' => false, 'handle' => 'showroom'],
            ],
            'pagination' => ['per_page' => 40, 'max_per_page' => 100],
        ]]);
});

it('refuses a guest, and a user without showroom.settings.view, while authorization is on', function (): void {
    config()->set('showroom.authorization.enabled', true);
    $ann = User::forceCreate(['name' => 'Ann', 'email' => 'ann@example.test', 'password' => 'x']);

    $this->asGuest()->getJson(route('showroom.settings-summary.show'))->assertUnauthorized();

    // Reading the catalog is not enough.
    grantShowroom($ann, 'showroom.products.view');

    $this->actingAs($ann)->getJson(route('showroom.settings-summary.show'))->assertForbidden();

    grantShowroom($ann, 'showroom.settings.view');

    $this->actingAs($ann)->getJson(route('showroom.settings-summary.show'))
        ->assertOk()
        ->assertJsonPath('data.authorization', true);
});

it('answers anyone while authorization is off', function (): void {
    config()->set('showroom.authorization.enabled', false);

    Gate::before(fn (mixed $user, string $ability): ?bool => $ability === 'viewAny' ? false : null);

    $this->getJson(route('showroom.settings-summary.show'))
        ->assertOk()
        ->assertJsonPath('data.authorization', false);
});
