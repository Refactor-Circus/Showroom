<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keen\Contracts\UnauditedActionEvent;
use RefactorCircus\Keystone\Contracts\ActionStartingEvent;

/**
 * One chunk of an owner upsert run is about to be written. `start` is the
 * position of its first record in the records sent.
 */
final class OwnerChunkUpsertingActionEvent implements ActionStartingEvent, UnauditedActionEvent
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        /** @var array{mode?: string, match?: string, start?: int, records?: list<mixed>} */
        public array $chunk,
    ) {}
}
