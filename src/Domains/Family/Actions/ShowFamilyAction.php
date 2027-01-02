<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Actions;

use RefactorCircus\Showroom\Domains\Family\Events\FamilyShowingActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyShownActionEvent;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyModel;
use Throwable;

final class ShowFamilyAction
{
    public function execute(FamilyModel $family): FamilyModel
    {
        FamilyShowingActionEvent::dispatch($family);

        try {
            $result = $this->perform($family);
        } catch (Throwable $exception) {
            FamilyShowingFailedActionEvent::dispatch($exception, $family);

            throw $exception;
        }

        FamilyShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(FamilyModel $family): FamilyModel
    {
        return $family->load(['labelAttribute', 'familyAttributes.group']);
    }
}
