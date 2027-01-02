<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Actions;

use Illuminate\Support\Facades\DB;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeOptionDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeOptionDeletingActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Events\AttributeOptionDeletingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Attribute\Models\AttributeOptionModel;
use RefactorCircus\Showroom\Jobs\PurgeAttributeValues;
use Throwable;

final class DeleteAttributeOptionAction
{
    public function execute(AttributeOptionModel $option): AttributeOptionModel
    {
        AttributeOptionDeletingActionEvent::dispatch($option);

        try {
            $result = $this->perform($option);
        } catch (Throwable $exception) {
            AttributeOptionDeletingFailedActionEvent::dispatch($exception, $option);

            throw $exception;
        }

        AttributeOptionDeletedActionEvent::dispatch($result);

        return $result;
    }

    private function perform(AttributeOptionModel $option): AttributeOptionModel
    {
        return DB::transaction(function () use ($option): AttributeOptionModel {
            $option->delete();

            PurgeAttributeValues::dispatch($option->attribute()->value('code') ?? '', $option->code)->afterCommit();

            return $option;
        });
    }
}
