<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Product\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Product\Models\ProductModel;
use Throwable;

/**
 * `ShowProductAction` threw after it announced `ProductShowingActionEvent`.
 * Carries what that event does, plus the exception, which still reaches the
 * caller.
 */
final class ProductShowingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public ProductModel $product,
    ) {}
}
