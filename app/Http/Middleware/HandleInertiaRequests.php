<?php

namespace App\Http\Middleware {

    use Illuminate\Database\Eloquent\Model;
    use App\Services\SettingsService;
    use Illuminate\Http\Request;
    use Inertia\Middleware;

    class HandleInertiaRequests extends Middleware
    {
        public function share(Request $request): array
        {
            return [
                'auth'     => [
                    'permissions'       => fn () => $request->user() ? $request->user()->getAllPermissions() : [],
                    'model_permissions' => fn () => $this->modelPermissions($request),
                    'user'              => fn () => $this->currentUser($request),
                ],
                'settings' => fn () => app(SettingsService::class),
            ];
        }

        private function modelPermissions(Request $request): ?array
        {
            $user = $request->user();

            if (!$user) {
                return null;
            }

            // find the first route-bound eloquent model.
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

        private function currentUser($request)
        {
            return $request->user() ? $request->user()?->toResource()->resolve($request) : null;
        }
    }
}
