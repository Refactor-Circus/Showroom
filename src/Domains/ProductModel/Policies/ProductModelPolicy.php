<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\ProductModel\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.product-models.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class ProductModelPolicy extends Policy
{
    protected function resources(): array
    {
        return ['product-models'];
    }
}
