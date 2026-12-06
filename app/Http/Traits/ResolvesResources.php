<?php

namespace App\Http\Traits {

    use Illuminate\Http\Resources\Json\JsonResource;

	trait ResolvesResources
	{
        protected function resource($resource, $data): array
        {
            return new $resource($data)->resolve(request());
        }
	}
}
