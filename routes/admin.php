<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\AdminController;
use App\Http\Controllers\Api\V1\Admin\UserController;

Route::middleware(['auth:sanctum', 'role:Super-Admin|Admin'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard']);
    Route::get('users', [UserController::class, 'index']);
    Route::put('users/{user}', [UserController::class, 'update']);
});
