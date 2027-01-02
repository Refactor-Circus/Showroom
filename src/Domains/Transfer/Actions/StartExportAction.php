<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Actions;

use RefactorCircus\Impex\Domains\Run\Models\RunModel;
use RefactorCircus\Showroom\Domains\Transfer\Data\StartExportData;
use RefactorCircus\Showroom\Domains\Transfer\Events\ExportStartedActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Events\ExportStartingActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Events\ExportStartingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException;
use RefactorCircus\Showroom\Impex\ImpexIntegration;
use Throwable;

final class StartExportAction
{
    public function __construct(private readonly ImpexIntegration $impex) {}

    /**
     * @throws TransfersDisabledException
     */
    public function execute(StartExportData $data): RunModel
    {
        ExportStartingActionEvent::dispatch($data);

        try {
            $result = $this->perform($data);
        } catch (Throwable $exception) {
            ExportStartingFailedActionEvent::dispatch($exception, $data);

            throw $exception;
        }

        ExportStartedActionEvent::dispatch($result);

        return $result;
    }

    private function perform(StartExportData $data): RunModel
    {
        if (! $this->impex->enabled()) {
            throw TransfersDisabledException::make();
        }

        return $this->impex->start(ImpexIntegration::EXPORT, [
            $data->query(),
            $data->format,
            $data->code,
            $data->published,
        ]);
    }
}
