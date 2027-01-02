<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Category\Data\UpdateCategoryData;
use RefactorCircus\Showroom\Domains\Category\Models\CategoryModel;
use Throwable;

/**
 * `UpdateCategoryAction` threw after it announced
 * `CategoryUpdatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class CategoryUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CategoryModel $category,
        public UpdateCategoryData $data,
    ) {}
}
