<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keen\Contracts\UnauditedActionEvent;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use Throwable;

/**
 * `UpsertAttributeOptionChunk` threw after it announced
 * `AttributeOptionChunkUpsertingActionEvent`. Carries what that event does,
 * plus the exception, which still reaches the caller.
 */
final class AttributeOptionChunkUpsertingFailedActionEvent implements ActionFailedEvent, UnauditedActionEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        /** @var array{mode?: string, start?: int, records?: list<mixed>} */
        public array $chunk,
    ) {}
}
