<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Category\Data\CreateCategoryData;
use Throwable;

/**
 * `CreateCategoryAction` threw after it announced
 * `CategoryCreatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class CategoryCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateCategoryData $data,
    ) {}
}
