<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Attribute\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.attribute-options.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class AttributeOptionPolicy extends Policy
{
    protected function resources(): array
    {
        return ['attribute-options'];
    }
}
