<?php

namespace Database\Seeders\Role;

use Database\Seeders\Role\RolePermissions\AssignAdminPermission;
use Database\Seeders\Role\RolePermissions\AssignSuperAdminPermission;
use Database\Seeders\Role\RolePermissions\AssignUserPermission;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CreatePermission::class,
            CreateRole::class,
            AssignSuperAdminPermission::class,
            AssignAdminPermission::class,
            AssignUserPermission::class,

        ]);
    }
}
