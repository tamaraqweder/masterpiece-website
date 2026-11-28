<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\BookingController;

Route::view('/museum', 'landing')->name('landing');// Home

Route::get('/', function () {

    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('login');
});


// Authentication

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// Admin Routes

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/time-slots', [TimeSlotController::class, 'index'])
            ->name('time-slots.index');

        Route::post('/time-slots', [TimeSlotController::class, 'store'])
            ->name('time-slots.store');

        Route::put('/time-slots/{id}', [TimeSlotController::class, 'update'])
            ->name('time-slots.update');

        Route::delete('/time-slots/{id}', [TimeSlotController::class, 'destroy'])
            ->name('time-slots.destroy');

        Route::get('/bookings', [BookingController::class, 'index'])
            ->name('bookings.index');

        Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel'])
            ->name('bookings.cancel');
    });