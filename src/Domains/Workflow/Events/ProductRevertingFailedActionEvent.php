<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Workflow\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Product\Models\ProductModel;
use RefactorCircus\Showroom\Domains\Workflow\Data\RevertProductData;
use Throwable;

/**
 * `RevertProductAction` threw after it announced
 * `ProductRevertingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductRevertingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ProductModel $product,
        public RevertProductData $data,
    ) {}
}
