<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\LessonController;
use App\Http\Controllers\Web\BookingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Guest routes
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

// Auth routes (from Breeze)
require __DIR__.'/auth.php';

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Lessons
    Route::get('/lessons', [LessonController::class, 'index'])
         ->name('lessons.index');

    Route::get('/lessons/create', [LessonController::class, 'create'])
         ->name('lessons.create')
         ->middleware('role:teacher,admin');

    Route::post('/lessons', [LessonController::class, 'store'])
         ->name('lessons.store')
         ->middleware('role:teacher,admin');

    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])
         ->name('lessons.show');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])
         ->name('bookings.index');

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])
         ->name('bookings.show');

    Route::post('/bookings', [BookingController::class, 'store'])
         ->name('bookings.store')
         ->middleware('role:parent');

    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])
         ->name('bookings.destroy');
});