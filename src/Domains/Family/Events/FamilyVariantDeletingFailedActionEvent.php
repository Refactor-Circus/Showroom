<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyVariantModel;
use Throwable;

/**
 * `DeleteFamilyVariantAction` threw after it announced
 * `FamilyVariantDeletingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class FamilyVariantDeletingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public FamilyVariantModel $familyVariant,
    ) {}
}
