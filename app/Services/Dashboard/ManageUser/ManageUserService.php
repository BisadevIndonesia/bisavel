<?php

namespace App\Services\Dashboard\ManageUser;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManageUserService
{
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

            return $user->load('roles');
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

            return $user->load('roles');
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

            $user->delete();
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
