<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use Throwable;

/**
 * `JoinProductExport` threw after it announced
 * `ProductExportJoiningActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductExportJoiningFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public string $runId,
        public int $parts,
        public string $format,
        public string $code,
    ) {}
}
