<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\ProductModel\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\ProductModel\Data\ListProductModelsData;
use Throwable;

/**
 * `ListProductModelsAction` threw after it announced
 * `ProductModelsListingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductModelsListingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ListProductModelsData $filters,
    ) {}
}
