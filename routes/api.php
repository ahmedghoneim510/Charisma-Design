<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\Product\ProductController;
use App\Http\Controllers\Api\StaticDataController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('resend-otp', [AuthController::class, 'resendOTP']);
        Route::post('send-otp', [AuthController::class, 'sendOTP']);
        Route::post('verify-otp', [AuthController::class, 'verifyOTP']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('can-change-mobile', [AuthController::class, 'canChangeMobile']);
        Route::post('change-mobile', [AuthController::class, 'changeMobile']);
        Route::post('chang-password', [AuthController::class, 'changePassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
        Route::delete('delete-account', [AuthController::class, 'deleteAccount']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::prefix('notification')->controller(NotificationController::class)->group(function () {
            Route::get('show', 'showNotifications');
            Route::get('unread', 'unreadNotifications');
            Route::get('mark-as-read', 'markAsRead');
        });
        Route::post('contact-us', [StaticDataController::class, 'contactUs']);
    });
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('forget-password', [AuthController::class, 'forgetPassword']);
    Route::post('detect-user-by-phone', [AuthController::class, 'detectUserByPhone']);

});




# Products
Route::prefix('products')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/low-stock', [ProductController::class, 'lowStock']);
    Route::get('/{product}', [ProductController::class, 'show']);
    Route::post('/', [ProductController::class, 'store']);
    Route::put('/{product}', [ProductController::class, 'update']);
    Route::delete('/{product}', [ProductController::class, 'destroy']);
    Route::post('/{product}/stock', [ProductController::class, 'adjustStock']);
});

