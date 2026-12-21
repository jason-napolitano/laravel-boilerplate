<?php

namespace App\Http\Traits {

    use Illuminate\Support\Facades\Auth;

    trait ManagesAuthentication
    {
        public function logoutAction(?callable $callable = null): void
        {
            Auth::guard('web')->logout();

            request()->session()->invalidate();
            request()->session()->regenerateToken();

            if ($callable) {
                $callable();
            }
        }
    }
}
