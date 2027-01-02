<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Workflow\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Product\Models\ProductModel;
use RefactorCircus\Showroom\Domains\Workflow\Data\ListProductVersionsData;
use Throwable;

/**
 * `ListProductVersionsAction` threw after it announced
 * `ProductVersionsListingActionEvent`. Carries what that event does, plus
 * the exception, which still reaches the caller.
 */
final class ProductVersionsListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ProductModel $product,
        public ListProductVersionsData $filters,
    ) {}
}
