<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Actions;

use RefactorCircus\Showroom\Domains\Owner\Events\OwnerTypeShowingActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerTypeShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Events\OwnerTypeShownActionEvent;
use RefactorCircus\Showroom\Domains\Owner\Models\OwnerTypeModel;
use Throwable;

final class ShowOwnerTypeAction
{
    public function execute(OwnerTypeModel $ownerType): OwnerTypeModel
    {
        OwnerTypeShowingActionEvent::dispatch($ownerType);

        try {
            $result = $this->perform($ownerType);
        } catch (Throwable $exception) {
            OwnerTypeShowingFailedActionEvent::dispatch($exception, $ownerType);

            throw $exception;
        }

        OwnerTypeShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(OwnerTypeModel $ownerType): OwnerTypeModel
    {
        return $ownerType->load('parentTypes')->loadCount('owners');
    }
}
