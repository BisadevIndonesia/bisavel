<?php

namespace Database\Seeders\Permission;

use Database\Seeders\Permission\RolePermissions\AssignAdminPermission;
use Database\Seeders\Permission\RolePermissions\AssignSuperAdminPermission;
use Database\Seeders\Permission\RolePermissions\AssignUserPermission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CreatePermission::class,
            AssignSuperAdminPermission::class,
            AssignAdminPermission::class,
            AssignUserPermission::class,
        ]);
    }
}
