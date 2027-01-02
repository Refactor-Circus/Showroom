<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel;

use RefactorCircus\Keen\Audit\AuditHooks;
use RefactorCircus\Keen\Facades\Keen;
use RefactorCircus\Keystone\Support\ServiceProvider;
use RefactorCircus\Showroom\Domains\Channel\Models\ChannelModel;
use RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel;

class ChannelServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // How the audit log (refactor-circus/keen) names them: the current locale's label, else the code.
        // Registered only while Showroom may audit (see Keen::mayAudit()), which
        // is known once every provider has booted.
        $this->app->booted(function (): void {
            if (! Keen::mayAudit('showroom')) {
                return;
            }

            $this->app->make(AuditHooks::class)
                ->label(ChannelModel::class, fn (ChannelModel $channel): string => $channel->label())
                ->label(LocaleModel::class, fn (LocaleModel $locale): string => $locale->label());
        });

        $this->loadApiRoutesFrom(__DIR__.'/routes.php');
    }
}
