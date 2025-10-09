<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    LessonController,
    BookingController,
    SubscriptionController,
    DashboardController
};

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Lessons
    Route::get('/lessons', [LessonController::class, 'index']);
    Route::get('/lessons/{lesson}', [LessonController::class, 'show']);
    Route::post('/lessons', [LessonController::class, 'store'])->middleware('role:teacher,admin');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->middleware('role:teacher,admin');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->middleware('role:teacher,admin');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('role:parent');
    Route::delete('/bookings/{booking}', [BookingController::class, 'cancel']);

    // Subscriptions
    Route::get('/subscriptions', [SubscriptionController::class, 'index']);
    Route::post('/subscriptions', [SubscriptionController::class, 'store'])->middleware('role:parent');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
});