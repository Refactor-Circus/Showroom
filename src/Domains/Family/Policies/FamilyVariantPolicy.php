<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.family-variants.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class FamilyVariantPolicy extends Policy
{
    protected function resources(): array
    {
        return ['family-variants'];
    }
}
