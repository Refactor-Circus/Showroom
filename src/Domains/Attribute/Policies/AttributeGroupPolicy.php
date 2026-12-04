<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.attribute-groups.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class AttributeGroupPolicy extends Policy
{
    protected function resources(): array
    {
        return ['attribute-groups'];
    }
}
