<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Association\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.association-types.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class AssociationTypePolicy extends Policy
{
    protected function resources(): array
    {
        return ['association-types'];
    }
}
