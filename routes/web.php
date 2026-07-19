<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('trips.index'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/trips', [TripController::class, 'index'])->name('trips.index');

Route::middleware('auth')->group(function () {
    Route::get('/trips/mine', [TripController::class, 'mine'])->name('trips.mine');
});

Route::get('/trips/{trip}', [TripController::class, 'show'])->name('trips.show');
