<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Channel\Data\UpdateLocaleData;
use RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel;
use Throwable;

/**
 * `UpdateLocaleAction` threw after it announced `LocaleUpdatingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class LocaleUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public LocaleModel $locale,
        public UpdateLocaleData $data,
    ) {}
}
