<?php

namespace App\Http\Controllers\Dashboard\ManageUser;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ManageUser\StoreUserRequest;
use App\Http\Requests\Dashboard\ManageUser\UpdateUserRequest;
use App\Models\User;
use App\Services\Dashboard\ManageRole\ManageRoleService;
use App\Services\Dashboard\ManageUser\ManageUserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ManageUserController extends Controller
{
    public function __construct(
        protected ManageUserService $manageUserService,
        protected ManageRoleService $manageRoleService,
    ) {}

    /**
     * Display Manage User Page.
     */
    public function index(Request $request): Response
    {
        Gate::authorize('view', User::class);

        $query = $request->query('query') ?? "";
        $perPage = $request->query('perPage') ?? 10;
        $role = $request->query('role') ?? 'all';

        return Inertia::render('Dashboard/ManageUser/Page', [
            'users' => $this->manageUserService->getUsers($query, $perPage, $role),
            'roles' => $this->manageRoleService->getRoles(),
            'filters' => [
                'query' => $query,
                'perPage' => $perPage,
                'role' => $role,
            ]
        ]);
    }

    /**
     * Store new user.
     */
    public function store(StoreUserRequest $request)
    {
        Gate::authorize('create', User::class);

        $this->manageUserService->create($request->validated());

        return back()->with(
            'success',
            'User created successfully.'
        );
    }

    /**
     * Update user.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        Gate::authorize('update', [$request->user(), User::class]);

        $this->manageUserService->update($user, $request->validated());

        return back()->with(
            'success',
            'User updated successfully'
        );
    }

    /**
     * Destroy user.
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', [$user, User::class]);

        $this->manageUserService->delete($user);

        return  back()->with(
            'success',
            'User deleted successfully'
        );
    }
}
