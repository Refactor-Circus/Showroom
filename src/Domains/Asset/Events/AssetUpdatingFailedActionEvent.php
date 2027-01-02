<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Asset\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Asset\Data\UpdateAssetData;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use Throwable;

/**
 * `UpdateAssetAction` threw after it announced `AssetUpdatingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class AssetUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public AssetModel $asset,
        public UpdateAssetData $data,
    ) {}
}
