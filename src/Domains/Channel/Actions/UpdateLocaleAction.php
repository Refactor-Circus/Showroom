<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel\Actions;

use Illuminate\Support\Facades\DB;
use RefactorCircus\Showroom\Domains\Channel\Data\UpdateLocaleData;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleUpdatedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleUpdatingActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleUpdatingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel;
use Throwable;

final class UpdateLocaleAction
{
    public function execute(LocaleModel $locale, UpdateLocaleData $data): LocaleModel
    {
        LocaleUpdatingActionEvent::dispatch($locale, $data);

        try {
            $result = $this->perform($locale, $data);
        } catch (Throwable $exception) {
            LocaleUpdatingFailedActionEvent::dispatch($exception, $locale, $data);

            throw $exception;
        }

        LocaleUpdatedActionEvent::dispatch($result);

        return $result;
    }

    private function perform(LocaleModel $locale, UpdateLocaleData $data): LocaleModel
    {
        return DB::transaction(function () use ($locale, $data): LocaleModel {
            if ($data->has('labels')) {
                $locale->labels = is_array($data->labels) ? $data->labels : [];
                $locale->save();
            }

            return $locale;
        });
    }
}
