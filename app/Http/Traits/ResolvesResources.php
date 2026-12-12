<?php

namespace App\Http\Traits {


    trait ResolvesResources
    {
        protected function resource($resource, $data): array
        {
            return new $resource($data)->resolve(request());
        }
    }
}
