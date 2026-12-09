<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.owners.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class OwnerPolicy extends Policy
{
    protected function resources(): array
    {
        return ['owners'];
    }
}
