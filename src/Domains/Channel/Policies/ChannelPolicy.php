<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Channel\Policies;

use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.channels.*`: `view` for reading, `create`, `update` and
 * `delete` for changing.
 */
class ChannelPolicy extends Policy
{
    protected function resources(): array
    {
        return ['channels'];
    }
}
