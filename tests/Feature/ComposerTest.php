<?php

declare(strict_types=1);

/**
 * @return array<string, mixed>
 */
function showroomComposer(): array
{
    /** @var array<string, mixed> $composer */
    $composer = json_decode((string) file_get_contents(dirname(__DIR__, 2).'/composer.json'), true, 512, JSON_THROW_ON_ERROR);

    return $composer;
}

/**
 * The packages listed under one composer.json section.
 *
 * @return list<string>
 */
function showroomComposerPackages(string $section): array
{
    /** @var array<string, string> $packages */
    $packages = showroomComposer()[$section] ?? [];

    return array_map('strval', array_keys($packages));
}

/**
 * The suite packages Showroom requires, each at its current major (D-001).
 */
const SHOWROOM_SUITE_REQUIRES = [
    'refactor-circus/impex' => '^5.0',
    'refactor-circus/keen' => '^4.0',
    'refactor-circus/keystone' => '^4.0',
];

it('requires Keystone 4, Keen 4 and Impex 5 as its suite packages', function (): void {
    /** @var array<string, string> $require */
    $require = showroomComposer()['require'];

    $suite = array_filter(
        $require,
        fn (string $package): bool => str_starts_with($package, 'refactor-circus/'),
        ARRAY_FILTER_USE_KEY,
    );

    expect($suite)->toBe(SHOWROOM_SUITE_REQUIRES);
});

it('requires only PHP, Laravel packages and its suite packages', function (): void {
    // CI's matrix step runs `composer require orchestra/testbench --no-update`
    // without --dev, which moves the dev dependency into require.
    $other = array_values(array_filter(
        showroomComposerPackages('require'),
        fn (string $package): bool => $package !== 'php'
            && ! array_key_exists($package, SHOWROOM_SUITE_REQUIRES)
            && $package !== 'orchestra/testbench'
            && ! str_starts_with($package, 'laravel/')
            && ! str_starts_with($package, 'illuminate/'),
    ));

    expect($other)->toBe([]);
});

it('develops against Cortex 4, and neither Keen nor Impex, which it requires', function (): void {
    /** @var array<string, string> $requireDev */
    $requireDev = showroomComposer()['require-dev'];

    expect($requireDev['refactor-circus/cortex'] ?? null)->toBe('^4.0')
        ->and($requireDev)->not->toHaveKey('refactor-circus/keen')
        ->and($requireDev)->not->toHaveKey('refactor-circus/impex');
});

it('suggests only Laravel Scout', function (): void {
    expect(showroomComposerPackages('suggest'))->toBe(['laravel/scout']);
});

it('aliases dev-main to 5.0.x-dev', function (): void {
    /** @var array{branch-alias?: array<string, string>} $extra */
    $extra = showroomComposer()['extra'];

    expect($extra['branch-alias'] ?? [])->toBe(['dev-main' => '5.0.x-dev']);
});

it('has no Atrium dependency, suggestion or conflict', function (string $section): void {
    expect(showroomComposerPackages($section))->not->toContain('refactor-circus/atrium');
})->with(['require', 'require-dev', 'suggest', 'conflict']);

it('declares only its Atrium front-end module under extra.atrium, no PHP plugin', function (): void {
    /** @var array<string, mixed> $extra */
    $extra = showroomComposer()['extra'] ?? [];

    expect($extra['atrium'] ?? null)->toBe([
        'key' => 'showroom',
        'scripts' => ['dist/atrium/atrium.js'],
        'styles' => ['dist/atrium/atrium.css'],
        'integration' => 'dist/atrium/integration.json',
    ]);
});

it('declares no Atrium repository', function (): void {
    /** @var list<array{type?: string, url?: string}> $repositories */
    $repositories = showroomComposer()['repositories'] ?? [];

    $urls = array_map(fn (array $repository): string => strtolower($repository['url'] ?? ''), $repositories);

    expect(array_filter($urls, fn (string $url): bool => str_contains($url, 'atrium')))->toBe([]);
});

it('drops PennantPlus: no dependency, suggestion or repository', function (string $section): void {
    expect(showroomComposerPackages($section))->not->toContain('refactor-circus/pennantplus');
})->with(['require', 'require-dev', 'suggest']);

it('declares no PennantPlus repository', function (): void {
    /** @var list<array{type?: string, url?: string}> $repositories */
    $repositories = showroomComposer()['repositories'] ?? [];

    $urls = array_map(fn (array $repository): string => strtolower($repository['url'] ?? ''), $repositories);

    expect(array_filter($urls, fn (string $url): bool => str_contains($url, 'pennantplus')))->toBe([]);
});

it('has no without-Atrium script, and composer test does not call one', function (): void {
    /** @var array<string, string|list<string>> $scripts */
    $scripts = showroomComposer()['scripts'];

    expect($scripts)->not->toHaveKey('test:without-atrium')
        ->and(array_values((array) $scripts['test']))->toBe(['@analyse', '@lint:check', '@test:types', '@test:unit']);
});
