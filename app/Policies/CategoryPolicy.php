<?php

namespace App\Policies {

    use App\Policies\Traits\ChecksIfAllowed;
    use App\Models;

    class CategoryPolicy
    {
        use ChecksIfAllowed;

        public function view(Models\User $user, Models\Category $category): bool
        {
            return $this->allows($user, 'read', $category);
        }

        public function update(Models\User $user, Models\Category $category): bool
        {
            return $this->allows($user, 'update', $category);
        }

        public function delete(Models\User $user, Models\Category $category): bool
        {
            return $this->allows($user, 'delete', $category);
        }
    }
}
