<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Category\Models\CategoryModel;
use Throwable;

/**
 * `ShowCategoryAction` threw after it announced
 * `CategoryShowingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class CategoryShowingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CategoryModel $category,
    ) {}
}
