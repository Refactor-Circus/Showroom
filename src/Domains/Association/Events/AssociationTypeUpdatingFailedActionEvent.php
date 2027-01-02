<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Association\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Association\Data\UpdateAssociationTypeData;
use RefactorCircus\Showroom\Domains\Association\Models\AssociationTypeModel;
use Throwable;

/**
 * `UpdateAssociationTypeAction` threw after it announced
 * `AssociationTypeUpdatingActionEvent`. Carries what that event does, plus
 * the exception, which still reaches the caller.
 */
final class AssociationTypeUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AssociationTypeModel $associationType,
        public UpdateAssociationTypeData $data,
    ) {}
}
