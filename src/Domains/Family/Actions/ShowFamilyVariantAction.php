<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Actions;

use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantShowingActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantShownActionEvent;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyVariantModel;
use Throwable;

final class ShowFamilyVariantAction
{
    public function execute(FamilyVariantModel $familyVariant): FamilyVariantModel
    {
        FamilyVariantShowingActionEvent::dispatch($familyVariant);

        try {
            $result = $this->perform($familyVariant);
        } catch (Throwable $exception) {
            FamilyVariantShowingFailedActionEvent::dispatch($exception, $familyVariant);

            throw $exception;
        }

        FamilyVariantShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(FamilyVariantModel $familyVariant): FamilyVariantModel
    {
        return $familyVariant->load(['family.familyAttributes', 'variantAttributes'])->loadCount('productModels');
    }
}
