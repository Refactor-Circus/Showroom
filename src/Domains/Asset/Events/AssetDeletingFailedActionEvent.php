<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Asset\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use Throwable;

/**
 * `DeleteAssetAction` threw after it announced `AssetDeletingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class AssetDeletingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AssetModel $asset,
    ) {}
}
