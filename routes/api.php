<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// I wanted some basic form of authentication so used sanctum.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);

    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.post');
});

Route::post('login', [UserController::class, 'login']);
Route::post('register', [UserController::class, 'register'])->name('register');

Route::post('logout', [UserController::class, 'logout'])->name('logout');
