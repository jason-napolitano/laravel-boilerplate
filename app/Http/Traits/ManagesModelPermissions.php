<?php

namespace App\Http\Traits {

    use Illuminate\Database;
    use App\Models\User;

    trait ManagesModelPermissions
    {
        public function modelPermissionData($model): array
        {
            return [
                'permissions' => config('model-permissions.permissions'),
                'users'       => $this->withPermissionsFor($model),
                'model'       => $model
            ];
        }

        public function withPermissionsFor(Database\Eloquent\Model $model, bool $paginate = true)
        {
            $query = User::query()
                ->whereDoesntHave('roles', function ($query) {
                    $query->where('name', config('auth.defaults.default_admin_role'));
                })
                ->with(['modelPermissions' => function ($query) use ($model) {
                    $query->where('permissionable_type', $model->getMorphClass())
                        ->where('permissionable_id', $model->getKey())
                        ->with('permission:id,name');
                }]);

            $transform = function (User $user) {
                return [
                    'id'                  => $user->id,
                    'name'                => $user->name,
                    'assignedPermissions' => $user->modelPermissions
                        ->pluck('permission.name')
                        ->filter()
                        ->values(),
                ];
            };

            return $paginate
                ? $query->paginate(config('app.default_pagination'), pageName: 'permissions')->through($transform)
                : $query->get()->map($transform)->values();
        }
    }
}
