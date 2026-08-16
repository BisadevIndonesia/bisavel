<?php

namespace App\Services\Dashboard\ManageUser;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLog\ActivityLogService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManageUserService
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * Get paginated users.
     */
    public function getUsers(
        ?string $search = null,
        int $perPage = 10,
        ?string $role = 'all',
    ): LengthAwarePaginator {
        return User::query()
            ->with('roles:uuid,name')
            ->when(
                filled($search),
                fn($query) => $query->where(function ($query) use ($search) {
                    $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
            )
            ->when(
                filled($role) && $role !== 'all',
                fn($query) => $query->whereHas(
                    'roles',
                    fn($query) => $query->where('uuid', $role)
                )
            )
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find user.
     */
    public function find(User $user): User
    {
        return $user->load('roles');
    }

    /**
     * Create user.
     */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $role = Role::findOrFail($data['role_id']);

            if ($role->name === RoleName::SUPER_ADMIN) {
                abort(403, 'The Super Admin role is already assigned to another user.');
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole($role);
            $freshUser = $user->load('roles');

            $this->activityLogService->logCrud(
                module: 'Users',
                action: 'CREATE',
                description: "Created user {$freshUser->name} ({$freshUser->email}).",
                model: $freshUser,
                after: [
                    'name' => $freshUser->name,
                    'email' => $freshUser->email,
                    'role' => $role->name,
                ]
            );

            return $freshUser;
        });
    }

    /**
     * Update user.
     */
    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $role = Role::findOrFail($data['role_id']);

            $currentRole = $user->getRoleNames()->first();
            $isSuperAdmin = $currentRole === RoleName::SUPER_ADMIN;
            $isTargetSuperAdmin = $role->name === RoleName::SUPER_ADMIN;

            if ($isSuperAdmin && ! $isTargetSuperAdmin) {
                abort(403, 'The Super Admin role cannot be removed or changed.');
            }

            if (! $isSuperAdmin && $isTargetSuperAdmin) {
                abort(403, 'The Super Admin role is already assigned to another user.');
            }

            $before = [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $currentRole,
            ];

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            if (!empty($data['password'])) {
                $user->update([
                    'password' => Hash::make($data['password']),
                ]);
            }

            if (array_key_exists('role_ids', $data)) {
                $user->syncRoles($data['role_ids']);
            }

            $updatedUser = $user->load('roles');

            $this->activityLogService->logCrud(
                module: 'Users',
                action: 'UPDATE',
                description: "Updated user {$updatedUser->name}.",
                model: $updatedUser,
                before: $before,
                after: [
                    'name' => $updatedUser->name,
                    'email' => $updatedUser->email,
                    'role' => $role->name,
                ]
            );

            return $updatedUser;
        });
    }

    /**
     * Delete user.
     */
    public function delete(User $user): void
    {
        DB::transaction(function () use ($user) {
            $currentRole = $user->getRoleNames()->first();

            if ($currentRole === RoleName::SUPER_ADMIN) {
                abort(403, 'The Super Admin cannot be deleted');
            }

            $before = [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $currentRole,
            ];

            $user->delete();

            $this->activityLogService->logCrud(
                module: 'Users',
                action: 'DELETE',
                description: "Deleted user {$user->name}.",
                model: User::class,
                before: $before
            );
        });
    }

    /**
     * Get user options.
     */
    public function getSelectOptions(): Collection
    {
        return User::query()
            ->with('roles:uuid,name')
            ->when(
                fn($query) => $query->whereHas(
                    'roles',
                    fn($query) => $query->where('name', 'User')
                )
            )
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }
}
