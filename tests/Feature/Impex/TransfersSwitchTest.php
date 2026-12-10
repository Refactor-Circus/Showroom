<?php

declare(strict_types=1);

use RefactorCircus\Impex\Domains\Flow\Services\FlowRegistry;
use RefactorCircus\Impex\Domains\Subscription\Services\StreamRegistry;
use RefactorCircus\Showroom\Domains\Transfer\Actions\StartExportAction;
use RefactorCircus\Showroom\Domains\Transfer\Data\StartExportData;
use RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException;
use RefactorCircus\Showroom\Domains\Transfer\Mcp\Tools\StartExportTool;
use RefactorCircus\Showroom\Domains\Transfer\Mcp\Tools\StartImportTool;
use RefactorCircus\Showroom\Impex\ImpexIntegration;

/**
 * Boots the application as a host configured it, so the Transfer routes,
 * flows and webhooks are read at boot. Product webhooks are on in every
 * test, so only the transfers switch keeps them off. A test in the
 * `transfers-off` group boots with `showroom.transfers.enabled` false; one in
 * the `impex-disabled` group boots with a published 2.x config's
 * `showroom.impex.enabled` false (D-004).
 */
trait BootsWithTransfersSwitch
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('showroom.impex.webhooks.enabled', true);

        if (in_array('transfers-off', $this->groups(), true)) {
            $app['config']->set('showroom.transfers.enabled', false);
        }

        if (in_array('impex-disabled', $this->groups(), true)) {
            $app['config']->set('showroom.impex.enabled', false);
        }
    }
}

uses(BootsWithTransfersSwitch::class);

/**
 * Showroom's flows Impex knows of.
 *
 * @return list<string>
 */
function showroomFlowSlugs(): array
{
    return array_values(array_filter(
        array_keys(app(FlowRegistry::class)->all()),
        fn (string $slug): bool => str_starts_with($slug, 'showroom:'),
    ));
}

/**
 * The names of the transfer tools ShowroomServer offers through tool search.
 *
 * @return list<string>
 */
function offeredTransferTools(): array
{
    $transfers = [app(StartImportTool::class)->name(), app(StartExportTool::class)->name()];

    return array_values(array_intersect($transfers, [...showroomToolSearch('start import'), ...showroomToolSearch('start export')]));
}

it('serves transfers by default: routes, tools, flows and webhooks', function (): void {
    expect(app(ImpexIntegration::class)->enabled())->toBeTrue()
        ->and(offeredTransferTools())->toBe([app(StartImportTool::class)->name(), app(StartExportTool::class)->name()])
        ->and(showroomFlowSlugs())->toContain(ImpexIntegration::IMPORT, ImpexIntegration::UPSERT, ImpexIntegration::EXPORT)
        ->and(app(ImpexIntegration::class)->webhooks())->toBeTrue()
        ->and(app(StreamRegistry::class)->has('showroom.products'))->toBeTrue();

    // The route is there: an empty import fails validation, not routing.
    $this->postJson('/showroom/imports', [])->assertUnprocessable();
});

it('serves no transfer route, tool, flow or webhook while transfers.enabled is off', function (): void {
    expect(app(ImpexIntegration::class)->enabled())->toBeFalse()
        ->and(offeredTransferTools())->toBe([])
        ->and(showroomFlowSlugs())->toBe([])
        ->and(app(ImpexIntegration::class)->webhooks())->toBeFalse()
        ->and(app(StreamRegistry::class)->has('showroom.products'))->toBeFalse();

    $this->postJson('/showroom/imports', [])->assertNotFound();
    $this->postJson('/showroom/exports', [])->assertNotFound();
})->group('transfers-off');

it('refuses to start a run from code while transfers.enabled is off', function (): void {
    $message = __('showroom::showroom.transfers_disabled');

    expect($message)->toContain('showroom.transfers.enabled')
        ->and(fn () => app(StartExportAction::class)->execute(new StartExportData))
        ->toThrow(TransfersDisabledException::class, $message)
        ->and(TransfersDisabledException::make()->render()->getStatusCode())->toBe(501);
})->group('transfers-off');

it('answers 501 to a transfer route switched off after boot', function (): void {
    config()->set('showroom.transfers.enabled', false);

    $this->postJson('/showroom/exports', [])
        ->assertStatus(501)
        ->assertJsonPath('message', __('showroom::showroom.transfers_disabled'));
});

it('still switches transfers off for a published impex.enabled false', function (): void {
    expect(app(ImpexIntegration::class)->enabled())->toBeFalse()
        ->and(offeredTransferTools())->toBe([])
        ->and(showroomFlowSlugs())->toBe([])
        ->and(app(StreamRegistry::class)->has('showroom.products'))->toBeFalse()
        ->and(fn () => app(StartExportAction::class)->execute(new StartExportData))
        ->toThrow(TransfersDisabledException::class);

    $this->postJson('/showroom/imports', [])->assertNotFound();
})->group('impex-disabled');
