<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Attribute\Data\CreateAttributeData;
use Throwable;

/**
 * `CreateAttributeAction` threw after it announced
 * `AttributeCreatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class AttributeCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateAttributeData $data,
    ) {}
}
