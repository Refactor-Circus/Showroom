<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Owner\Data\UpsertOwnersData;
use Throwable;

/**
 * `UpsertOwnersAction` threw after it announced
 * `OwnersUpsertingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class OwnersUpsertingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public UpsertOwnersData $data,
    ) {}
}
