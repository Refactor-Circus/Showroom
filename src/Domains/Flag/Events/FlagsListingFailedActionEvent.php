<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Flag\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Flag\Data\ListFlagsData;
use Throwable;

/**
 * `ListFlagsAction` threw after it announced `FlagsListingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class FlagsListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ListFlagsData $filters,
    ) {}
}
