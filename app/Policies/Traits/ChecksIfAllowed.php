<?php

namespace App\Policies\Traits {

    use Illuminate\Database\Eloquent\Model;
    use App\Models\User;

    trait ChecksIfAllowed
    {
        public function allows(User $user, string $permission, ?Model $model = null): bool
        {
            // global permission, either directly assigned or inherited
            // through one of the user's roles.
            if ($user->hasPermissionTo($permission)) {
                return true;
            }

            // a model-specific permission requires a model.
            if (!$model) {
                return false;
            }

            return $user->modelPermissions()
                ->where('permissionable_type', $model->getMorphClass())
                ->where('permissionable_id', $model->getKey())
                ->whereHas(
                    'permission',
                    fn ($query) => $query
                        ->where('name', $permission)
                )
                ->exists();
        }
    }
}
