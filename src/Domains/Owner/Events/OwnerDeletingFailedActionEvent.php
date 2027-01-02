<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerModel;
use Throwable;

/**
 * `DeleteOwnerAction` threw after it announced `OwnerDeletingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class OwnerDeletingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public OwnerModel $owner,
    ) {}
}
