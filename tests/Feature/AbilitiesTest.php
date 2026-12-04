<?php

declare(strict_types=1);

use RefactorCircus\Keystone\Authorization\Abilities;
use RefactorCircus\Showroom\Support\Authorization\ShowroomAbilities;

it('defines every Showroom ability with a description and its default roles', function (): void {
    $defined = array_filter(app(Abilities::class)->all(), fn (string $name): bool => str_starts_with($name, 'showroom.'), ARRAY_FILTER_USE_KEY);

    expect(array_keys($defined))->toEqualCanonicalizing(array_keys(ShowroomAbilities::ABILITIES));

    foreach ($defined as $name => $ability) {
        expect($name)->toMatch('/^showroom\.[a-z-]+\.[a-z-]+$/')
            ->and($ability['description'])->toBe(ShowroomAbilities::ABILITIES[$name])->not->toBe('');
    }
});

it('grants admin every ability, and member viewing the catalog records', function (): void {
    $defined = app(Abilities::class)->all();
    $member = ['products', 'product-models', 'families', 'family-variants', 'attributes', 'attribute-groups', 'attribute-options', 'association-types', 'categories', 'channels', 'locales', 'owners', 'owner-types', 'flags', 'assets'];

    foreach (array_keys(ShowroomAbilities::ABILITIES) as $name) {
        $expected = in_array($name, array_map(fn (string $resource): string => 'showroom.'.$resource.'.view', $member), true) ? ['admin', 'member'] : ['admin'];

        expect($defined[$name]['grantTo'])->toBe($expected, $name);
    }

    expect($defined['showroom.settings.view']['grantTo'])->toBe(['admin'])
        ->and($defined['showroom.history.view']['grantTo'])->toBe(['admin'])
        ->and($defined['showroom.products.publish']['grantTo'])->toBe(['admin']);
});

it('names in the bundled policies only resources it defines abilities for', function (): void {
    $defined = array_keys(ShowroomAbilities::ABILITIES);

    foreach (config('showroom.policies') as $policy) {
        $resources = (fn (): array => $this->resources())->call(new $policy);

        expect($resources)->not->toBeEmpty();

        foreach ($resources as $resource) {
            expect($defined)->toContain('showroom.'.$resource.'.view', 'showroom.'.$resource.'.update');
        }
    }
});
