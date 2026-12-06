<?php

namespace App\Models\Traits {

    use App\Models\UserModelPermission;
    use Illuminate\Database\Eloquent;

    trait HasPermissions
    {
        public function modelHasPermissions(): Eloquent\Relations\MorphMany
        {
            return $this->morphMany(UserModelPermission::class, 'permissionable');
        }
    }
}
