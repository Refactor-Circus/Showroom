<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Transfer\Data\StartExportData;
use Throwable;

/**
 * `StartExportAction` threw after it announced `ExportStartingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class ExportStartingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public StartExportData $data,
    ) {}
}
