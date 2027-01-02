<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Actions;

use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeShowingActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeShownActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeModel;
use Throwable;

final class ShowAttributeAction
{
    public function execute(AttributeModel $attribute): AttributeModel
    {
        AttributeShowingActionEvent::dispatch($attribute);

        try {
            $result = $this->perform($attribute);
        } catch (Throwable $exception) {
            AttributeShowingFailedActionEvent::dispatch($exception, $attribute);

            throw $exception;
        }

        AttributeShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(AttributeModel $attribute): AttributeModel
    {
        $attribute->load('group');

        if ($attribute->type->hasOptions()) {
            $attribute->load('options');
        }

        return $attribute;
    }
}
