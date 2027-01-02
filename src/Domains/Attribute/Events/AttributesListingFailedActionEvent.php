<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Attribute\Data\ListAttributesData;
use Throwable;

/**
 * `ListAttributesAction` threw after it announced
 * `AttributesListingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class AttributesListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ListAttributesData $filters,
    ) {}
}
