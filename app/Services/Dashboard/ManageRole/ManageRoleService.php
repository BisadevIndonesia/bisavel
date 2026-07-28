<?php

namespace App\Services\Dashboard\ManageRole;

use App\Models\Role;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ManageRoleService
{
    /**
     * Get paginated roles.
     */
    public function getRoles(
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        return Role::query()
            ->with([
                'users',
                'permissions',
            ])
            ->withCount([
                'users',
                'permissions',
            ])
            ->when(
                $search,
                fn($query) => $query->where('name', 'like', "%{$search}%")
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Create role.
     */
    public function create(array $data): Role
    {
        return DB::transaction(function () use ($data) {

            return Role::create([
                'name' => $data['name'],
            ]);
        });
    }


    /**
     * Update role.
     */
    public function update(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {

            $role->update([
                'name' => $data['name'],
            ]);

            return $role->refresh();
        });
    }

    /**
     * Delete role.
     */
    public function delete(Role $role): void
    {
        DB::transaction(function () use ($role) {
            $role->delete();
        });
    }

    /**
     * Sync Perminssion.
     */
    public function syncPermissions(Role $role, array $permissionIds): Role
    {
        DB::transaction(function () use ($role, $permissionIds) {
            $role->syncPermissions($permissionIds);
        });

        return $role->load('permissions');
    }

    /**
     * Sync Perminssion.
     */
    public function revokePermissions(Role $role, array $permissionIds): Role
    {
        DB::transaction(function () use ($role, $permissionIds) {
            $role->revokePermissions($permissionIds);
        });

        return $role->load('permissions');
    }
}
