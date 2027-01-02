<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel\Actions;

use Illuminate\Support\Facades\DB;
use RefactorCircus\Showroom\Domains\Channel\Data\CreateLocaleData;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleCreatedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleCreatingActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Events\LocaleCreatingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Channel\Models\LocaleModel;
use Throwable;

final class CreateLocaleAction
{
    public function execute(CreateLocaleData $data): LocaleModel
    {
        LocaleCreatingActionEvent::dispatch($data);

        try {
            $result = $this->perform($data);
        } catch (Throwable $exception) {
            LocaleCreatingFailedActionEvent::dispatch($exception, $data);

            throw $exception;
        }

        LocaleCreatedActionEvent::dispatch($result);

        return $result;
    }

    private function perform(CreateLocaleData $data): LocaleModel
    {
        return DB::transaction(function () use ($data): LocaleModel {
            return LocaleModel::query()->create([
                'code' => $data->code,
                'labels' => $data->labels ?? [],
            ]);
        });
    }
}
