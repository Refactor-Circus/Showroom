<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Family\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.families.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class FamilyPolicy extends Policy
{
    protected function resources(): array
    {
        return ['families'];
    }
}
