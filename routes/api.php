<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\OtpAuthController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\MoneyAccountController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashBoardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/register/user', [UserAuthController::class, 'register']);
    Route::post('/login/user', [UserAuthController::class, 'login'])->middleware('throttle:3,1');
    Route::post('/login/admin', [AdminAuthController::class, 'login'])->middleware('throttle:3,1');
    Route::post('/forgot-password', [OtpAuthController::class, 'forgotPassword'])->middleware('throttle:5,1');
    Route::post('/verify-reset-otp', [OtpAuthController::class, 'verifyResetOtp'])->middleware('throttle:3,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/reset-password', [OtpAuthController::class, 'resetPassword'])->middleware('throttle:5,1');
        Route::post('/logout/user', [UserAuthController::class, 'logout']);
        Route::post('/logout/admin', [AdminAuthController::class, 'logout']);
        Route::post('/add/admins', [AdminAuthController::class, 'addAdmin']);
        Route::delete('delete/admins/{admin}', [AdminAuthController::class, 'deleteAdmin']);

        Route::post('/storebooks', [AdminBookController::class, 'store']);
        Route::patch('/updatebooks/{book_id}', [AdminBookController::class, 'update']);
        Route::delete('/deletebooks/{book_id}', [AdminBookController::class, 'destroy']);

        Route::get('/favorites', [FavoriteController::class, 'index']);
        Route::post('/favorites/{book_id}', [FavoriteController::class, 'store']);
        Route::delete('/favorites/{book_id}', [FavoriteController::class, 'destroy']);
    });
});

Route::controller(BookController::class)->group(function () {
    Route::get('/categories', 'categories');
    Route::get('/searchbooks', 'search');
    Route::get('/getbook/{book_id}', 'getBookDetail');
});

// PIERRE: notifications, report for user, account management for suoer admins
// REBAL: OTP, forgot password, admin report
// Orders Endpoints, all require auth:
Route::middleware('auth:sanctum')->group(function () {

// REBAL USE THIS CONTROLLER FOR REPORTS
    Route::get('/reports/users', [ReportController::class, 'getUserReport']);
    Route::get('/reports/admins', [ReportController::class, 'getAdminReport']);

    Route::get('/users', [DashBoardController::class, 'getUsers']);
    Route::get('/admins', [DashBoardController::class, 'getAdmins']);

    Route::patch('/money-accounts/{user_id}/deposits', [MoneyAccountController::class, 'deposit']);
    Route::get('/money-accounts/{user_id}', [MoneyAccountController::class, 'getBalance']);

    Route::get('/orders', [OrderController::class, 'getOrders']);
    Route::post('/orders', [OrderController::class, 'placeOrder']);

    Route::get('/orders/{order_id}', [OrderDetailController::class, 'getOrder']);
    Route::patch('/orders/{order_id}', [OrderDetailController::class, 'updateOrder']);
    Route::delete('/orders/{order_id}', [OrderDetailController::class, 'cancelOrder']); // this is a soft deletion of course
});
