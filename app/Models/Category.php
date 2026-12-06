<?php

namespace App\Models {

    use App\Models\Traits\HasPermissions;

    class Category extends BaseModel
    {
        use HasPermissions;

        /** @inheritDoc **/
        protected $fillable = [
            'name'
        ];
    }
}
