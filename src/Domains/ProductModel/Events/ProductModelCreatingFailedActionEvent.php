<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\ProductModel\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\ProductModel\Data\CreateProductModelData;
use Throwable;

/**
 * `CreateProductModelAction` threw after it announced
 * `ProductModelCreatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductModelCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateProductModelData $data,
    ) {}
}
