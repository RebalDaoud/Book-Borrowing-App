<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/register/user', [UserAuthController::class, 'register']);
    Route::post('/login/user', [UserAuthController::class, 'login'])->middleware('throttle:3,1');;
    Route::post('/login/admin', [AdminAuthController::class, 'login'])->middleware('throttle:3,1');;

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout/user', [UserAuthController::class, 'logout']);
        Route::post('/logout/admin', [AdminAuthController::class, 'logout']);
    });
});
