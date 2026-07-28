<?php

namespace Database\Seeders\Permission\RolePermissions;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class AssignSuperAdminPermission extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $user = Role::findByName('Super Admin');

        $user->givePermissionTo([
            'permission.assign'
        ]);
    }
}
