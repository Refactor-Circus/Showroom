<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Attribute\Data\ListAttributeOptionsData;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel;
use Throwable;

/**
 * `ListAttributeOptionsAction` threw after it announced
 * `AttributeOptionsListingActionEvent`. Carries what that event does, plus
 * the exception, which still reaches the caller.
 */
final class AttributeOptionsListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AttributeModel $attribute,
        public ListAttributeOptionsData $filters,
    ) {}
}
