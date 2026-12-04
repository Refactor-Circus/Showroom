<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.attributes.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class AttributePolicy extends Policy
{
    protected function resources(): array
    {
        return ['attributes'];
    }
}
