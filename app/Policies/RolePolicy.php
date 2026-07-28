<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct() {}

    public function view(User $user): bool
    {
        return $user->can('role.view');
    }

    public function create(User $user): bool
    {
        return $user->can('role.create');
    }

    public function update(User $user): bool
    {
        return $user->can('role.update');
    }
    public function delete(User $user): bool
    {
        return $user->can('role.delete');
    }
}
