<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Flag\Actions;

use RefactorCircus\Showroom\Domains\Flag\Events\FlagShowingActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Events\FlagShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Events\FlagShownActionEvent;
use RefactorCircus\Showroom\Domains\Flag\Models\FlagModel;
use Throwable;

final class ShowFlagAction
{
    public function execute(FlagModel $flag): FlagModel
    {
        FlagShowingActionEvent::dispatch($flag);

        try {
            $result = $this->perform($flag);
        } catch (Throwable $exception) {
            FlagShowingFailedActionEvent::dispatch($exception, $flag);

            throw $exception;
        }

        FlagShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(FlagModel $flag): FlagModel
    {
        return $flag;
    }
}
