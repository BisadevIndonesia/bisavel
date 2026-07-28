<?php

namespace Database\Seeders\User;

use Database\Seeders\User\RolePermissions\AssignAdminPermission;
use Database\Seeders\User\RolePermissions\AssignSuperAdminPermission;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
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
            AssignSuperAdminPermission::class,
            CreateUser::class,
        ]);
    }
}
