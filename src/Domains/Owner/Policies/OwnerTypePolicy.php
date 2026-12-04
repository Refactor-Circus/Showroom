<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Owner\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.owner-types.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class OwnerTypePolicy extends Policy
{
    protected function resources(): array
    {
        return ['owner-types'];
    }
}
