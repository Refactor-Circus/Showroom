<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Association\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Association\Data\ListAssociationTypesData;
use Throwable;

/**
 * `ListAssociationTypesAction` threw after it announced
 * `AssociationTypesListingActionEvent`. Carries what that event does, plus
 * the exception, which still reaches the caller.
 */
final class AssociationTypesListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ListAssociationTypesData $filters,
    ) {}
}
