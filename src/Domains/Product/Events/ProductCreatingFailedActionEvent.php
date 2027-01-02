<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Product\Events;

use Illuminate\Queue\SerializesModels;
use RefactorCircus\Keystone\Contracts\ActionFailedEvent;
use RefactorCircus\Keystone\Events\DispatchesFailure;
use RefactorCircus\Showroom\Domains\Product\Data\CreateProductData;
use Throwable;

/**
 * `CreateProductAction` threw after it announced
 * `ProductCreatingActionEvent`. Carries what that event does, plus the
 * exception, which still reaches the caller.
 */
final class ProductCreatingFailedActionEvent implements ActionFailedEvent
{
    use DispatchesFailure;
    use SerializesModels;

    public function __construct(
        public Throwable $exception,
        public CreateProductData $data,
    ) {}
}
