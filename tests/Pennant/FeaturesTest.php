<?php

declare(strict_types=1);

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Laravel\Pennant\Feature;
use RefactorCircus\Impex\Domains\Flow\Services\FlowRegistry;
use RefactorCircus\Impex\Domains\Subscription\Services\StreamRegistry;
use RefactorCircus\Showroom\Domains\Search\Events\ProductsQueuedForSync;
use RefactorCircus\Showroom\Domains\Transfer\Actions\StartExportAction;
use RefactorCircus\Showroom\Domains\Transfer\Data\StartExportData;
use RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException;
use RefactorCircus\Showroom\Impex\ImpexIntegration;

it('defines a flag for each of its features', function (): void {
    expect(Feature::defined())->toContain('showroom.api', 'showroom.mcp', 'showroom.history.api', 'showroom.history.mcp', 'showroom.cortex', 'showroom.transfers', 'showroom.webhooks');
});

it('offers transfers and the product stream only while their flags are on', function (): void {
    $flows = app(FlowRegistry::class);
    $streams = app(StreamRegistry::class);

    expect($flows->has(ImpexIntegration::IMPORT))->toBeTrue()
        ->and($streams->has('showroom.products'))->toBeFalse();
    $this->postJson('/showroom/imports', [])->assertUnprocessable();

    Feature::for(null)->activate('showroom.webhooks');

    expect($streams->has('showroom.products'))->toBeTrue();

    Feature::for(null)->deactivate('showroom.transfers');

    expect($flows->has(ImpexIntegration::IMPORT))->toBeFalse()
        ->and($streams->has('showroom.products'))->toBeFalse()
        ->and(fn () => app(StartExportAction::class)->execute(new StartExportData))->toThrow(TransfersDisabledException::class);
    $this->postJson('/showroom/imports', [])->assertNotFound();
});

it('reports product changes only while the webhooks flag is on', function (): void {
    Feature::for(null)->deactivate('showroom.webhooks');
    event(new ProductsQueuedForSync(['missing']));

    $queries = [];
    DB::listen(function (QueryExecuted $query) use (&$queries): void {
        $queries[] = $query->sql;
    });

    event(new ProductsQueuedForSync(['missing']));
    expect($queries)->toBe([]);

    Feature::for(null)->activate('showroom.webhooks');
    event(new ProductsQueuedForSync(['missing']));
    expect($queries)->not->toBe([]);
});
