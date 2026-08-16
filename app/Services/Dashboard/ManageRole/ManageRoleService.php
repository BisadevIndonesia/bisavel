<?php

namespace App\Services\Dashboard\ManageRole;

use App\Models\Role;
use App\Services\ActivityLog\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ManageRoleService
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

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
            $role = Role::create([
                'name' => $data['name'],
            ]);

            $this->activityLogService->logCrud(
                module: 'Roles',
                action: 'CREATE',
                description: "Created role {$role->name}.",
                model: $role,
                after: ['name' => $role->name]
            );

            return $role;
        });
    }

    /**
     * Update role.
     */
    public function update(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $before = ['name' => $role->name];

            $role->update([
                'name' => $data['name'],
            ]);

            $refreshed = $role->refresh();

            $this->activityLogService->logCrud(
                module: 'Roles',
                action: 'UPDATE',
                description: "Updated role {$refreshed->name}.",
                model: $refreshed,
                before: $before,
                after: ['name' => $refreshed->name]
            );

            return $refreshed;
        });
    }

    /**
     * Delete role.
     */
    public function delete(Role $role): void
    {
        DB::transaction(function () use ($role) {
            $before = ['name' => $role->name];

            $role->delete();

            $this->activityLogService->logCrud(
                module: 'Roles',
                action: 'DELETE',
                description: "Deleted role {$before['name']}.",
                model: Role::class,
                before: $before
            );
        });
    }

    /**
     * Sync Perminssion.
     */
    public function syncPermissions(Role $role, array $permissionIds): Role
    {
        DB::transaction(function () use ($role, $permissionIds) {
            $before = $role->permissions()->pluck('name')->toArray();

            $role->syncPermissions($permissionIds);

            $freshRole = $role->load('permissions');
            $after = $freshRole->permissions->pluck('name')->toArray();

            $this->activityLogService->logCrud(
                module: 'Permissions',
                action: 'UPDATE',
                description: "Synced permissions for role {$role->name}.",
                model: $freshRole,
                before: ['permissions' => $before],
                after: ['permissions' => $after]
            );
        });

        return $role->load('permissions');
    }

    /**
     * Sync Perminssion.
     */
    public function revokePermissions(Role $role, array $permissionIds): Role
    {
        DB::transaction(function () use ($role, $permissionIds) {
            $before = $role->permissions()->pluck('name')->toArray();

            $role->revokePermissions($permissionIds);

            $freshRole = $role->load('permissions');
            $after = $freshRole->permissions->pluck('name')->toArray();

            $this->activityLogService->logCrud(
                module: 'Permissions',
                action: 'UPDATE',
                description: "Revoked permissions for role {$role->name}.",
                model: $freshRole,
                before: ['permissions' => $before],
                after: ['permissions' => $after]
            );
        });

        return $role->load('permissions');
    }
}
