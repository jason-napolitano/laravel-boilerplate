<?php

namespace App\Http\Controllers {

    use Illuminate\Routing\Attributes\Controllers\Authorize;
    use App\Http\Traits\ManagesAuthentication;
    use App\Http\Traits\ResolvesResources;
    use Illuminate\Support\Facades\Gate;
    use App\Http\Resources\UserResource;
    use Illuminate\Http\Request;
    use App\Http\Requests;
    use Inertia\Response;
    use Illuminate\Http;
    use App\Models;

    class UserController extends Controller
    {
        use ManagesAuthentication;
        use ResolvesResources;

        #[Authorize('viewAny', Models\User::class)]
        public function index(): Response
        {
            $exclude = ['create', 'restore', 'read', 'update', 'delete', '*', 'view_dashboard'];

            $bannedUsers = Models\User::with('roles')->isBanned()->paginate($this->settings->items_per_page);
            $users = Models\User::with(['roles', 'permissions', 'roles.permissions',])
                ->isNotBanned()
                ->paginate($this->settings->items_per_page)
                ->through(fn ($user) => $user->setRelation('permissions', $user->getAllPermissions()));

            $permissions = Models\Permission::whereNotIn('name', $exclude)->get();
            $roles = Models\Role::all();

            return inertia('users/index', compact('users', 'bannedUsers', 'roles', 'permissions'));
        }

        #[Authorize('view', 'user')]
        public function show(Models\User $user): Response
        {
            $passkeys = $user->passkeys()->get(['id', 'name', 'created_at', 'last_used_at',]);

            return inertia('users/show', [
                'user'     => $this->resource(UserResource::class, $user),
                'passkeys' => $passkeys,
            ]);
        }

        #[Authorize('create', Models\User::class)]
        public function store(Requests\Users\CreateUserRequest $request): Http\RedirectResponse
        {
            $user = Models\User::create($request->validated());
            $user->assignRole($request['role_id']);

            return back();
        }

        #[Authorize('update', 'user')]
        public function update(Requests\Users\UpdateUserRequest $request, Models\User $user): Http\RedirectResponse
        {
            $user->update($request->validated());

            return to_route('users.show', $user);
        }

        #[Authorize('delete', 'user')]
        public function destroy(Models\User $user): Http\RedirectResponse
        {
            if ($user->is(user())) {
                $this->logoutAction(
                    static fn () => $user->delete()
                );
                return to_route('login');
            }

            if (!$user->hasRole('admin')) {
                $user->delete();
            }

            return back();
        }

        public function updateImage(Requests\Users\UpdateImageRequest $request, Models\User $user): Http\RedirectResponse
        {
            $request->validated();

            $user->updateImage(directory: 'avatars', column: 'avatar');

            return back();
        }

        #[Authorize('deleteImage', 'user')]
        public function destroyImage(Models\User $user): Http\RedirectResponse
        {
            $user->deleteImage(column: 'avatar');

            return back();
        }

        public function toggleBan(Models\User $user): Http\RedirectResponse
        {
            Gate::authorize('banUser', $user);

            $user->toggleBan();

            return back();
        }

        public function updateRole(Request $request, Models\User $user): Http\RedirectResponse
        {
            Gate::authorize('updateRole', $user);

            $user->syncRoles($request['role']['id']);

            return back();
        }

        public function updatePermission(Request $request, Models\User $user): Http\RedirectResponse
        {
            Gate::authorize('updatePermission', $user);

            if ($user->hasDirectPermission($request['permission']['id'])) {
                $user->revokePermissionTo($request['permission']['id']);
            } else {
                $user->givePermissionTo($request['permission']['id']);
            }

            return back();
        }
    }
}
