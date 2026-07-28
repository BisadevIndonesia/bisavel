<?php

namespace Database\Seeders\Role\RolePermissions;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            'role.view',
            'role.create',
            'role.update',
            'role.delete',
        ]);
    }
}
