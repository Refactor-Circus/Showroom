<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Asset\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.assets.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class AssetPolicy extends Policy
{
    protected function resources(): array
    {
        return ['assets'];
    }
}
