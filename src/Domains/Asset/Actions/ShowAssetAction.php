<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Asset\Actions;

use RefactorCircus\Showroom\Domains\Asset\Events\AssetShowingActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetShownActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use Throwable;

final class ShowAssetAction
{
    public function execute(AssetModel $asset): AssetModel
    {
        AssetShowingActionEvent::dispatch($asset);

        try {
            $result = $this->perform($asset);
        } catch (Throwable $exception) {
            AssetShowingFailedActionEvent::dispatch($exception, $asset);

            throw $exception;
        }

        AssetShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(AssetModel $asset): AssetModel
    {
        return $asset->load(['products', 'productModels', 'owners']);
    }
}
