<?php

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

// --------------------------------------------------
// if the function doesn't exist, let's create it!
if (!function_exists('user')) {
    /**
     * Shorthand for auth()->user()
     *
     * @return Authenticatable|null
     */
    function user(): ?Authenticatable
    {
        return auth()->user();
    }
}
