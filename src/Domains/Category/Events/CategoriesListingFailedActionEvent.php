<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Category\Data\ListCategoriesData;
use Throwable;

/**
 * `ListCategoriesAction` threw after it announced
 * `CategoriesListingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class CategoriesListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ListCategoriesData $filters,
    ) {}
}
