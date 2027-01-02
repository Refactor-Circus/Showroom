<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\ProductModel\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\ProductModel\Data\UpdateProductModelData;
use RefactorCircus\Showroom\Domains\ProductModel\Models\ProductModelModel;
use Throwable;

/**
 * `UpdateProductModelAction` threw after it announced
 * `ProductModelUpdatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductModelUpdatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ProductModelModel $productModel,
        public UpdateProductModelData $data,
    ) {}
}
