<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Owner\Data\UpdateOwnerTypeData;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerTypeModel;
use Throwable;

/**
 * `UpdateOwnerTypeAction` threw after it announced
 * `OwnerTypeUpdatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class OwnerTypeUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public OwnerTypeModel $ownerType,
        public UpdateOwnerTypeData $data,
    ) {}
}
