<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Association\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Association\Data\CreateAssociationTypeData;
use Throwable;

/**
 * `CreateAssociationTypeAction` threw after it announced
 * `AssociationTypeCreatingActionEvent`. Carries what that event does, plus
 * the exception, which still reaches the caller.
 */
final class AssociationTypeCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateAssociationTypeData $data,
    ) {}
}
