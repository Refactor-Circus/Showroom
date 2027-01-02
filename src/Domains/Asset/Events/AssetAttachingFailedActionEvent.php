<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Asset\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Asset\Data\AttachAssetData;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use Throwable;

/**
 * `AttachAssetAction` threw after it announced `AssetAttachingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class AssetAttachingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AssetModel $asset,
        public AttachAssetData $data,
    ) {}
}
