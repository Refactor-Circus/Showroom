<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Channel\Data\ListLocalesData;
use Throwable;

/**
 * `ListLocalesAction` threw after it announced `LocalesListingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class LocalesListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ListLocalesData $filters,
    ) {}
}
