<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Product\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Product\Data\UpsertProductsData;
use Throwable;

/**
 * `UpsertProductsAction` threw after it announced
 * `ProductsUpsertingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductsUpsertingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public UpsertProductsData $data,
    ) {}
}
