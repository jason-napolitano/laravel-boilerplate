<?php

namespace App\Policies {

    use App\Models;

    class CategoryPolicy
    {
        use Traits\ChecksIfAllowed;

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

        public function restore(Models\User $user, Models\Category $category): bool
        {
            return $this->allows($user, 'restore', $category);
        }
    }
}
