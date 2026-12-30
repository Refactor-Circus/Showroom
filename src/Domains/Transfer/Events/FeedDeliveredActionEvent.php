<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFinishedEvent;

/**
 * A feed file was delivered to its URL, and `status` is the answer, or it was
 * handed to its Impex channel, and `messageId` is the ledger message that says
 * when it arrives (`sent_at`, or `failed()`).
 */
final class FeedDeliveredActionEvent implements ActionFinishedEvent
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public string $asset,
        public string $runId,
        public ?int $status,
        public ?string $messageId = null,
    ) {}
}
