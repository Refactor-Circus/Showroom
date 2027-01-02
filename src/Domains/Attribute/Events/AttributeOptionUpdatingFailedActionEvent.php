<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Attribute\Data\UpdateAttributeOptionData;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeOptionModel;
use Throwable;

/**
 * `UpdateAttributeOptionAction` threw after it announced
 * `AttributeOptionUpdatingActionEvent`. Carries what that event does, plus
 * the exception, which still reaches the caller.
 */
final class AttributeOptionUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AttributeOptionModel $option,
        public UpdateAttributeOptionData $data,
    ) {}
}
