<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Attribute\Data\UpdateAttributeData;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel;
use Throwable;

/**
 * `UpdateAttributeAction` threw after it announced
 * `AttributeUpdatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class AttributeUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AttributeModel $attribute,
        public UpdateAttributeData $data,
    ) {}
}
