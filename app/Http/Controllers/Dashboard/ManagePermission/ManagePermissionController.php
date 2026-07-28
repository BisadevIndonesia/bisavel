<?php

namespace App\Http\Controllers\Dashboard\ManagePermission;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ManageRole\SyncRolePermissionRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Services\Dashboard\ManageRole\ManageRoleService;
use Illuminate\Support\Facades\Gate;

class ManagePermissionController extends Controller
{
    public function __construct(
        protected ManageRoleService $manageRoleService,
    ) {}

    public function syncPermissions(
        SyncRolePermissionRequest $request,
        Role $role
    ) {
        Gate::authorize('assign', Permission::class);

        $this->manageRoleService->syncPermissions($role, $request->validated());

        return back()->with(
            'success',
            'Permission updated successfully.'
        );
    }
}
