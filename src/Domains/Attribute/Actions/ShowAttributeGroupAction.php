<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Actions;

use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeGroupShowingActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeGroupShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeGroupShownActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeGroupModel;
use Throwable;

final class ShowAttributeGroupAction
{
    public function execute(AttributeGroupModel $group): AttributeGroupModel
    {
        AttributeGroupShowingActionEvent::dispatch($group);

        try {
            $result = $this->perform($group);
        } catch (Throwable $exception) {
            AttributeGroupShowingFailedActionEvent::dispatch($exception, $group);

            throw $exception;
        }

        AttributeGroupShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(AttributeGroupModel $group): AttributeGroupModel
    {
        return $group->load('groupedAttributes')->loadCount('groupedAttributes');
    }
}
