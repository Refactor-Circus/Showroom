<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Asset\Actions;

use Illuminate\Support\Facades\DB;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetDeletingActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Events\AssetDeletingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use RefactorCircus\Showroom\Domains\Asset\Services\AssetStorage;
use Throwable;

final class DeleteAssetAction
{
    public function __construct(private readonly AssetStorage $storage) {}

    public function execute(AssetModel $asset): AssetModel
    {
        AssetDeletingActionEvent::dispatch($asset);

        try {
            $result = $this->perform($asset);
        } catch (Throwable $exception) {
            AssetDeletingFailedActionEvent::dispatch($exception, $asset);

            throw $exception;
        }

        AssetDeletedActionEvent::dispatch($result);

        return $result;
    }

    /**
     * Links go with the asset; the foreign key cascades. The file goes too,
     * unless `showroom.media.delete_files` is off - once the delete commits,
     * so a rollback keeps the file its record still points at.
     */
    private function perform(AssetModel $asset): AssetModel
    {
        return DB::transaction(function () use ($asset): AssetModel {
            $asset->delete();

            DB::afterCommit(fn () => $this->storage->delete($asset));

            return $asset;
        });
    }
}
