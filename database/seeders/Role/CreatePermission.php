<?php

namespace Database\Seeders\Role;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreatePermission extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create([
            'name' => 'role.view',
        ]);
        Permission::create([
            'name' => 'role.create',
        ]);
        Permission::create([
            'name' => 'role.update',
        ]);
        Permission::create([
            'name' => 'role.delete',
        ]);
    }
}
