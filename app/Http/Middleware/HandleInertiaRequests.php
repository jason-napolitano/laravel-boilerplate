<?php

namespace App\Http\Middleware {

    use Illuminate\Database\Eloquent\Model;
    use App\Services\SettingsService;
    use Illuminate\Http\Request;
    use Inertia\Middleware;

    class HandleInertiaRequests extends Middleware
    {
        public function version(Request $request): ?string
        {
            return parent::version($request);
        }

        public function share(Request $request): array
        {
            return [
                ...parent::share($request),
                'auth'              => [
                    'model_permissions' => fn () => $this->getModelPermissions($request),
                    'permissions' => fn () => $request->user()
                        ? $request->user()->getPermissionsViaRoles()
                        : [],
                    'user'        => fn () => $request->user()
                        ? $request->user()->only('id', 'name', 'email')
                        : null,
                ],
                'settings'          => fn () => app(SettingsService::class),
            ];
        }

        protected function getModelPermissions(Request $request): ?array
        {
            $user = $request->user();

            if (!$user) {
                return null;
            }

            // Find the first route-bound Eloquent model.
            $model = collect($request->route()?->parameters() ?? [])->first(
                fn ($parameter) => $parameter instanceof Model
            );

            if (!$model) {
                return null;
            }

            $permissions = $user->modelPermissions()
                ->where('permissionable_type', $model->getMorphClass())
                ->where('permissionable_id', $model->getKey())
                ->with('permission:id,name')
                ->get()
                ->pluck('permission')
                ->filter()
                ->unique('id')
                ->values();

            return [
                'type'        => $model->getMorphClass(),
                'id'          => $model->getKey(),
                'permissions' => $permissions,
            ];
        }
    }
}
