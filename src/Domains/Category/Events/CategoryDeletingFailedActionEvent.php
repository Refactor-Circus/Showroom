<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Category\Models\CategoryModel;
use Throwable;

/**
 * `DeleteCategoryAction` threw after it announced
 * `CategoryDeletingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class CategoryDeletingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CategoryModel $category,
    ) {}
}
