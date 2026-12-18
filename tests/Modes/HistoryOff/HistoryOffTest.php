<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use RefactorCircus\Keen\Facades\Keen;

it('registers no history route while showroom.keen.history.routes is off', function (): void {
    expect(Route::getRoutes()->getByName('showroom.history.index'))->toBeNull()
        ->and(Route::getRoutes()->getByName('showroom.products.index'))->not->toBeNull();
});

it('offers no history tool while showroom.keen.history.mcp is off', function (): void {
    expect(Keen::audits('showroom'))->toBeTrue()
        ->and(showroomToolSearch('list-showroom-history-tool'))->not->toContain('list-showroom-history-tool');
});
