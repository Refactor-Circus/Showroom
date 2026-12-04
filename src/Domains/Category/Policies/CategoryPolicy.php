<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Category\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.categories.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class CategoryPolicy extends Policy
{
    protected function resources(): array
    {
        return ['categories'];
    }
}
