<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Association\Actions;

use RefactorCircus\Showroom\Domains\Association\Events\AssociationTypeShowingActionEvent;
use RefactorCircus\Showroom\Domains\Association\Events\AssociationTypeShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Association\Events\AssociationTypeShownActionEvent;
use RefactorCircus\Showroom\Domains\Association\Models\AssociationTypeModel;
use Throwable;

final class ShowAssociationTypeAction
{
    public function execute(AssociationTypeModel $associationType): AssociationTypeModel
    {
        AssociationTypeShowingActionEvent::dispatch($associationType);

        try {
            $result = $this->perform($associationType);
        } catch (Throwable $exception) {
            AssociationTypeShowingFailedActionEvent::dispatch($exception, $associationType);

            throw $exception;
        }

        AssociationTypeShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(AssociationTypeModel $associationType): AssociationTypeModel
    {
        return $associationType->loadCount('associations');
    }
}
