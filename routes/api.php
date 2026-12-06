<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers;

Route::middleware('auth:sanctum')->group(function () {
    // ------------------------------------------------------------------------
    // permissions
    Route::post('permissions/check', [Controllers\API\PermissionController::class, 'check'])
        ->name('api.permissions.check');
});
