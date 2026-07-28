<?php

namespace App\Http\Controllers\Dashboard\ManageRole;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ManageRole\StoreRoleRequest;
use App\Http\Requests\Dashboard\ManageRole\SyncRolePermissionRequest;
use App\Http\Requests\Dashboard\ManageRole\UpdateRoleRequest;
use App\Models\Role;
use App\Services\Dashboard\ManagePermission\PermissionService;
use App\Services\Dashboard\ManageRole\ManageRoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ManageRoleController extends Controller
{
    public function __construct(
        protected ManageRoleService $manageRoleService,
        protected PermissionService $permissionService,
    ) {}

    /**
     * Display Manage Role Page.
     */
    public function index(Request $request): Response
    {
        Gate::authorize('view', Role::class);

        $query = $request->query('query');

        return Inertia::render('Dashboard/ManageRole/Page', [
            'pagination' => $this->manageRoleService->getRoles($query),
            'permissions' => $this->permissionService->getPermissions(),
            'filters' => [
                'query' => $query,
            ],
        ]);
    }

    public function store(StoreRoleRequest $request)
    {
        Gate::authorize('create', Role::class);

        $this->manageRoleService->create($request->validated());

        return back()->with(
            'success',
            'Role created successfully.'
        );
    }

    public function update(
        UpdateRoleRequest $request,
        Role $role
    ) {
        Gate::authorize('update', Role::class);

        $this->manageRoleService->update(
            $role,
            $request->validated()
        );

        return back()->with(
            'success',
            'Role updated successfully.'
        );
    }

    public function destroy(Role $role)
    {
        Gate::authorize('delete', Role::class);

        $this->manageRoleService->delete($role);

        return back()->with(
            'success',
            'Role deleted successfully.'
        );
    }
}
