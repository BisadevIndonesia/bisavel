<?php

namespace App\Services\Dashboard\ManagePermission;

use App\Models\Permission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PermissionService
{
    /**
     * Get paginated permissions.
     */
    public function getPermissions(
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        return Permission::query()
            ->withCount('roles')
            ->when(
                filled($search),
                fn($query) => $query->where('name', 'like', "%{$search}%")
            )
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find permission.
     */
    public function find(int $id): Permission
    {
        return Permission::with('roles')
            ->findOrFail($id);
    }

    /**
     * Create permission.
     */
    public function create(array $data): Permission
    {
        return DB::transaction(function () use ($data) {

            return Permission::create([
                'name' => $data['name'],
                'guard_name' => 'web',
            ]);
        });
    }

    /**
     * Update permission.
     */
    public function update(
        Permission $permission,
        array $data
    ): Permission {
        return DB::transaction(function () use ($permission, $data) {

            $permission->update([
                'name' => $data['name'],
            ]);

            return $permission->refresh();
        });
    }

    /**
     * Delete permission.
     */
    public function delete(Permission $permission): void
    {
        DB::transaction(function () use ($permission) {

            $permission->delete();
        });
    }
}
