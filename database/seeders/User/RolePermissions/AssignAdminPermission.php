<?php

namespace Database\Seeders\User\RolePermissions;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class AssignAdminPermission extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $user = Role::findByName('Admin');

        $user->givePermissionTo([
            'users.view',
        ]);
    }
}
