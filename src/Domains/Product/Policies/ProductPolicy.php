<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Domains\Product\Policies;

use Illuminate\Database\Eloquent\Model;
use RefactorCircus\Showroom\Domains\Workflow\Enums\Transition;
use RefactorCircus\Showroom\Support\Policies\Policy;

/**
 * Asks `showroom.products.*`: `view` for reading (versions and completeness
 * follow it), `create`, `update` and `delete` for changing, and the
 * workflow and transfer abilities below.
 */
class ProductPolicy extends Policy
{
    protected function resources(): array
    {
        return ['products'];
    }

    /**
     * Whether the user may move the product through the workflow: approving
     * and rejecting need `review`, publishing and unpublishing `publish`,
     * and submitting, archiving and restoring `update`.
     */
    public function transition(Model $user, Model $model, Transition $transition): bool
    {
        return $this->permits($user, match ($transition) {
            Transition::Approve, Transition::Reject => 'review',
            Transition::Publish, Transition::Unpublish => 'publish',
            Transition::Submit, Transition::Archive, Transition::Restore => 'update',
        });
    }

    /**
     * Whether the user may start a product import. Ask with the class.
     */
    public function import(Model $user): bool
    {
        return $this->permits($user, 'import');
    }

    /**
     * Whether the user may start a product export. Ask with the class.
     */
    public function export(Model $user): bool
    {
        return $this->permits($user, 'export');
    }
}
