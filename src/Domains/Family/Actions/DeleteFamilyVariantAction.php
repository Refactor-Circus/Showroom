<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Actions;

use Illuminate\Support\Facades\DB;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantDeletedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantDeletingActionEvent;
use RefactorCircus\Showroom\Domains\Family\Events\FamilyVariantDeletingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Family\Models\FamilyVariantModel;
use RefactorCircus\Showroom\Exceptions\ModelInUseException;
use Throwable;

final class DeleteFamilyVariantAction
{
    public function execute(FamilyVariantModel $familyVariant): FamilyVariantModel
    {
        FamilyVariantDeletingActionEvent::dispatch($familyVariant);

        try {
            $result = $this->perform($familyVariant);
        } catch (Throwable $exception) {
            FamilyVariantDeletingFailedActionEvent::dispatch($exception, $familyVariant);

            throw $exception;
        }

        FamilyVariantDeletedActionEvent::dispatch($result);

        return $result;
    }

    private function perform(FamilyVariantModel $familyVariant): FamilyVariantModel
    {
        return DB::transaction(function () use ($familyVariant): FamilyVariantModel {
            $models = $familyVariant->productModels()->count();

            if ($models > 0) {
                throw ModelInUseException::familyVariantHasModels($familyVariant->code, $models);
            }

            $familyVariant->delete();

            return $familyVariant;
        });
    }
}
