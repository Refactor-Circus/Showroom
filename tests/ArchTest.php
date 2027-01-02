<?php

declare(strict_types=1);

use RefactorCircus\Keystone\Data\Data;
use RefactorCircus\Keystone\Testing\Arch;
use RefactorCircus\Showroom\Support\Tables;
use Symfony\Component\Finder\Finder;

const SHOWROOM_DOMAINS = __DIR__.'/../src/Domains';

// The domain Actions and the Impex flow steps, which keep their stored names.
const SHOWROOM_ACTIONS = [SHOWROOM_DOMAINS.'/*/Actions/*.php', __DIR__.'/../src/Impex/Actions/*.php'];

arch()->preset()->php();

arch()->preset()->security();

arch('it will not use dd(), ddd(), env(), or exit()')
    ->expect(['dd', 'ddd', 'env', 'exit'])
    ->each->not->toBeUsed();

arch('the package source declares strict types')
    ->expect('RefactorCircus\Showroom')
    ->toUseStrictTypes();

// Showroom's PHP knows nothing of Atrium: its Atrium module is JS only
// (atrium/, dist/atrium, extra.atrium), so no class names Atrium.
arch('no Showroom class uses an Atrium class')
    ->expect('RefactorCircus\Showroom')
    ->not->toUse('RefactorCircus\Atrium');

// Impex is a dependency, kept behind one seam as layering: core names none
// of its classes, so a core switch such as ProductChangeCapture is read by
// src/Impex, never the other way round. The Transfer domain starts Impex
// runs and returns them, behind ImpexIntegration::enabled(), so it is the
// only declared exception (D-012); nothing else outside src/Impex may join it.
arch('code outside src/Impex uses no Impex class')
    ->expect('RefactorCircus\Showroom')
    ->not->toUse('RefactorCircus\Impex')
    ->ignoring([
        'RefactorCircus\Showroom\Impex',
        'RefactorCircus\Showroom\Domains\Transfer',
    ]);

// What Keystone 3 removed or moved to Keen and Cortex, and the optional-Impex
// guard Showroom 3 dropped, stay out of the code, config, migrations,
// workbench and tests. This file names them to look for them, so it skips
// itself. Calls to the removed Package::audits() and
// Package::authorizeHistory() are PHPStan's to catch.
arch('nothing names what Keystone 3 or Showroom 3 removed')
    ->expect(function (): array {
        $root = dirname(__DIR__);
        $needles = [
            'Keystone\Audit\\',
            'Keystone\Contracts\UnauditedActionEvent',
            'Keystone\Cortex\\',
            'ListHistoryTool',
            'ListShowroomHistoryTool',
            'registerCortex',
            'loadHistoryRoutes',
            'withoutHistory',
            'ImpexMissingException',
            'class_exists(ImpexServiceProvider',
        ];

        $folders = array_map(fn (string $folder): string => $root.'/'.$folder, ['src', 'config', 'database', 'workbench', 'tests']);
        $offenders = [];

        foreach (Finder::create()->files()->in($folders)->exclude(['storage', 'node_modules', 'vendor']) as $file) {
            if ($file->getRealPath() === realpath(__FILE__)) {
                continue;
            }

            $contents = $file->getContents();

            foreach ($needles as $needle) {
                if (str_contains($contents, $needle)) {
                    $offenders[] = substr($file->getPathname(), strlen($root) + 1).': '.$needle;
                }
            }
        }

        return $offenders;
    })
    ->toBeEmpty();

arch('models are final')
    ->expect(Arch::domainNamespaces('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Models'))
    ->classes()
    ->toBeFinal();

arch('domain models are named for their entity and end in Model')
    ->expect(Arch::domainNamespaces('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Models'))
    ->toHaveSuffix('Model');

arch('actions are final')
    ->expect(Arch::domainNamespaces('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Actions'))
    ->classes()
    ->toBeFinal();

arch('actions take their input as Data objects, not arrays')
    ->expect(fn (): array => array_values(array_filter(
        array_map(function (string $action): ?string {
            foreach ((new ReflectionMethod($action, 'execute'))->getParameters() as $parameter) {
                $type = $parameter->getType();

                if ($type instanceof ReflectionNamedType && $type->getName() === 'array' && in_array($parameter->getName(), ['data', 'filters', 'input', 'attributes', 'values', 'options'], true)) {
                    return $action.'::execute($'.$parameter->getName().')';
                }
            }

            return null;
        }, Arch::domainClasses('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Actions')),
    )))
    ->toBeEmpty();

arch('action input validates itself')
    ->expect(fn (): array => Arch::dataWithoutRules(Arch::domainClasses('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Data')))
    ->toBeEmpty();

// Parity is the default, with declared exceptions: an Action missing from a
// surface fails unless PARITY_EXCEPTIONS lists it with a reason.
arch('every use case is reachable from the HTTP API and MCP')
    ->expect(fn (): array => parityGaps())
    ->toBeEmpty();

arch('every action dispatches a starting, a finished and a failed event')
    ->expect(fn (): array => Arch::actionEventGaps(SHOWROOM_ACTIONS, failed: true))
    ->toBeEmpty();

arch('actions write inside a transaction')
    ->expect(fn (): array => Arch::writesOutsideTransactions(SHOWROOM_ACTIONS))
    ->toBeEmpty();

arch('every model fires an event for every lifecycle hook')
    ->expect(fn (): array => Arch::modelEventGaps(Arch::domainClasses('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Models')))
    ->toBeEmpty();

arch('requests validate once, with the Data rules, and build from what they validated')
    ->expect(fn (): array => array_values(array_filter(
        [...(array) glob(SHOWROOM_DOMAINS.'/*/Http/Requests/*.php'), ...(array) glob(SHOWROOM_DOMAINS.'/*/Mcp/Requests/*.php')],
        fn (string $path): bool => str_contains((string) file_get_contents($path), 'Data::from('),
    )))
    ->toBeEmpty();

arch('data are final and readonly')
    ->expect(Arch::domainNamespaces('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Data'))
    ->classes()
    ->toBeFinal()
    ->toBeReadonly();

arch('Data classes live in a domain\'s Data directory')
    ->expect(fn (): array => array_values(array_filter(
        array_map(
            fn (string $path): string => 'RefactorCircus\\Showroom\\'.str_replace(['/', '.php'], ['\\', ''], substr($path, strlen(dirname(SHOWROOM_DOMAINS)) + 1)),
            array_keys(iterator_to_array(new RegexIterator(
                new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(SHOWROOM_DOMAINS), FilesystemIterator::SKIP_DOTS)),
                '#/[A-Z]\w*\.php$#',
            ))),
        ),
        fn (string $class): bool => is_subclass_of($class, Data::class) && ! str_contains($class, '\\Data\\'),
    )))
    ->toBeEmpty();

arch('every model has a policy in showroom.policies')
    ->expect(fn (): array => Arch::modelsWithoutPolicies(
        Arch::domainClasses('RefactorCircus\Showroom', SHOWROOM_DOMAINS, 'Models'),
        (require __DIR__.'/../config/showroom.php')['policies'],
    ))
    ->toBeEmpty();

arch('tables are named through Tables, never as literals')
    ->expect(fn (): array => Arch::literalTableNames(
        [...array_values(array_filter(
            array_map(fn (SplFileInfo $file): string => $file->getPathname(), iterator_to_array(new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__.'/../src', FilesystemIterator::SKIP_DOTS)))),
            fn (string $path): bool => str_ends_with($path, '.php') && ! str_ends_with(str_replace('\\', '/', $path), 'Support/Tables.php'),
        )), ...(array) glob(__DIR__.'/../database/migrations/*.php')],
        array_values(Tables::DEFAULTS),
    ))
    ->toBeEmpty();
