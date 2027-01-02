<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Actions;

use RefactorCircus\Showroom\Domains\Category\Events\CategoryShowingActionEvent;
use RefactorCircus\Showroom\Domains\Category\Events\CategoryShowingFailedActionEvent;
use RefactorCircus\Showroom\Domains\Category\Events\CategoryShownActionEvent;
use RefactorCircus\Showroom\Domains\Category\Models\CategoryModel;
use Throwable;

final class ShowCategoryAction
{
    public function execute(CategoryModel $category): CategoryModel
    {
        CategoryShowingActionEvent::dispatch($category);

        try {
            $result = $this->perform($category);
        } catch (Throwable $exception) {
            CategoryShowingFailedActionEvent::dispatch($exception, $category);

            throw $exception;
        }

        CategoryShownActionEvent::dispatch($result);

        return $result;
    }

    private function perform(CategoryModel $category): CategoryModel
    {
        $category->load(['parent', 'children'])->loadCount(['products', 'productModels']);

        return $category->setRelation('chain', $category->chain());
    }
}
