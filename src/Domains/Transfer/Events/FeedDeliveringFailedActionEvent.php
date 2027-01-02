<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use Throwable;

/**
 * `DeliverFeed` threw after it announced `FeedDeliveringActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class FeedDeliveringFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public string $asset,
        public string $url,
        public string $channel,
        public string $runId,
        public ?string $through,
    ) {}
}
