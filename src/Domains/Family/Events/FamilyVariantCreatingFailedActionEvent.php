<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Family\Data\CreateFamilyVariantData;
use Throwable;

/**
 * `CreateFamilyVariantAction` threw after it announced
 * `FamilyVariantCreatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class FamilyVariantCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateFamilyVariantData $data,
    ) {}
}
