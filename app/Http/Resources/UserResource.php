<?php

namespace App\Http\Resources {

    use Illuminate\Http\Request;
    use Illuminate\Http\Resources\Json\JsonResource;

    class UserResource extends JsonResource
    {
        /**
         * Transform the resource into an array.
         *
         * @return array<string, mixed>
         */
        public function toArray(Request $request): array
        {
            return [
                'id'            => $this->id,
                'avatar'        => $this->avatar,
                'website'       => $this->website,
                'is_banned'     => $this->is_banned,
                'created_at'    => $this->created_at,
                'updated_at'    => $this->updated_at,
                'last_login_at' => $this->last_login_at,
                'last_login_ip' => $this->last_login_ip,
                'month_created' => $this->month_created,
                'year_created'  => $this->year_created,
                'username'      => $this->username,
                'name'          => $this->name,
                'email'         => $this->email,
                'biography'     => $this->biography,
            ];
        }
    }
}
