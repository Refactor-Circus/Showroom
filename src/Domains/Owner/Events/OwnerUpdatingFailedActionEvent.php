<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Owner\Data\UpdateOwnerData;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerModel;
use Throwable;

/**
 * `UpdateOwnerAction` threw after it announced `OwnerUpdatingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class OwnerUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public OwnerModel $owner,
        public UpdateOwnerData $data,
    ) {}
}
