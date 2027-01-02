<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer;

use RefactorCircus\Keystone\Support\ServiceProvider;
use RefactorCircus\Showroom\Impex\ImpexIntegration;

class TransferServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Imports and exports are Impex runs: offered only while transfers are on.
        if (! $this->app->make(ImpexIntegration::class)->registers()) {
            return;
        }

        $this->loadFeatureRoutesFrom('transfers', __DIR__.'/routes.php');
    }
}
