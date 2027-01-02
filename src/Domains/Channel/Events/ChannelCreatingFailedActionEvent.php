<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Channel\Data\CreateChannelData;
use Throwable;

/**
 * `CreateChannelAction` threw after it announced
 * `ChannelCreatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ChannelCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateChannelData $data,
    ) {}
}
