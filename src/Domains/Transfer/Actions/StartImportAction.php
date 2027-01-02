<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Transfer\Actions;

use Illuminate\Validation\ValidationException;
use RefactorCircus\Impex\Domains\Run\Models\RunModel;
use RefactorCircus\Showroom\Domains\Asset\Actions\CreateAssetAction;
use RefactorCircus\Showroom\Domains\Asset\Data\CreateAssetData;
use RefactorCircus\Showroom\Domains\Asset\Models\AssetModel;
use RefactorCircus\Showroom\Domains\Transfer\Data\StartImportData;
use RefactorCircus\Showroom\Domains\Transfer\Events\ImportStartedActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Events\ImportStartingActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Events\ImportStartingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Transfer\Exceptions\TransfersDisabledException;
use RefactorCircus\Showroom\Impex\ImpexIntegration;
use Throwable;

final class StartImportAction
{
    public function __construct(private readonly ImpexIntegration $impex) {}

    /**
     * @throws TransfersDisabledException|ValidationException
     */
    public function execute(StartImportData $data): RunModel
    {
        ImportStartingActionEvent::dispatch($data);

        try {
            $result = $this->perform($data);
        } catch (Throwable $exception) {
            ImportStartingFailedActionEvent::dispatch($exception, $data);

            throw $exception;
        }

        ImportStartedActionEvent::dispatch($result);

        return $result;
    }

    private function perform(StartImportData $data): RunModel
    {
        // Checked before the asset is stored, so a switched-off import keeps nothing.
        if (! $this->impex->enabled()) {
            throw TransfersDisabledException::make();
        }

        $asset = match (true) {
            $data->file !== null => app(CreateAssetAction::class)->execute(new CreateAssetData(file: $data->file)),
            $data->url !== null => app(CreateAssetAction::class)->execute(new CreateAssetData(url: $data->url)),
            default => AssetModel::query()->where('code', $data->asset)->firstOrFail(),
        };

        $format = $data->format ?? $this->formatOf($asset);

        return $this->impex->start(ImpexIntegration::IMPORT, [
            $asset->code,
            $format,
            $data->mode,
        ]);
    }

    /**
     * @throws ValidationException
     */
    private function formatOf(AssetModel $asset): string
    {
        return match (strtolower(pathinfo($asset->filename, PATHINFO_EXTENSION))) {
            'csv' => 'csv',
            'jsonl', 'ndjson' => 'jsonl',
            default => throw ValidationException::withMessages([
                'format' => sprintf('Cannot tell the format of "%s"; send format csv or jsonl.', $asset->filename),
            ]),
        };
    }
}
