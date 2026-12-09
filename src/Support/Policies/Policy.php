<?php

declare(strict_types=1);

namespace RefactorCircus\Showroom\Support\Policies;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use RefactorCircus\Keystone\Policies\Policy as BasePolicy;

/**
 * The bundled catalog policy: each ability asks the bound `Permissions` for
 * `showroom.{resource}.{action}` (see `ShowroomAbilities`), so a role store
 * decides, or the host's Gate without one. `viewAny` and `view` need
 * `view`; `create`, `update` and `delete` their own ability.
 *
 * Each policy is registered from `showroom.policies`, so an application
 * changes the rules by pointing a model at its own class there. A record
 * that belongs to another (an association, a version, a completeness score)
 * follows whichever policy is registered for that record through
 * `defersTo()`, and names the resources of its possible parents.
 */
abstract class Policy extends BasePolicy
{
    /**
     * The resource segments of the abilities this policy checks:
     * `['products']` asks `showroom.products.view`. A child record lists
     * each kind of record it may belong to, any of which allows.
     *
     * @return list<string>
     */
    abstract protected function resources(): array;

    public function viewAny(Model $user): bool
    {
        return $this->permits($user, 'view');
    }

    public function view(Model $user, Model $model): bool
    {
        return $this->permits($user, 'view');
    }

    public function create(Model $user): bool
    {
        return $this->permits($user, 'create');
    }

    public function update(Model $user, Model $model): bool
    {
        return $this->permits($user, 'update');
    }

    public function delete(Model $user, Model $model): bool
    {
        return $this->permits($user, 'delete');
    }

    /**
     * Whether the user holds `showroom.{resource}.{action}` for one of the
     * policy's resources. Showroom has no tenant model, so abilities are
     * asked globally.
     */
    protected function permits(Model $user, string $action): bool
    {
        foreach ($this->resources() as $resource) {
            if ($this->allowsAbility($user instanceof Authenticatable ? $user : null, 'showroom.'.$resource.'.'.$action)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Ask the Gate about the record a child record belongs to, so the child
     * follows whichever policy is registered for it. A child whose parent is
     * gone is refused.
     */
    protected function defersTo(Model $user, string $ability, ?Model $parent): bool
    {
        return $parent !== null && $this->allowsOn($user instanceof Authenticatable ? $user : null, $ability, $parent);
    }
}
