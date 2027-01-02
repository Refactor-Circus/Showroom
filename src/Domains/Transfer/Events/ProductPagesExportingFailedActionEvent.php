<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keen\Contracts\UnauditedActionEvent;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use Throwable;

/**
 * `ExportProductPages` threw after it announced
 * `ProductPagesExportingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductPagesExportingFailedActionEvent implements ActionFailedEvent, UnauditedActionEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        /** @var array<string, mixed> */
        public array $query,
        public string $runId,
        public bool $published,
    ) {}
}
