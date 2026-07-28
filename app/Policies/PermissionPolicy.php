<?php

namespace App\Policies;

use App\Models\User;

class PermissionPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function assign(User $user): bool
    {
        return $user->can(['permission.assign']);
    }
}
