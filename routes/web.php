<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', [ProfileController::class, 'index'])->name('home');

// Login routes
Route::get('/login', [ProfileController::class, 'showLogin'])->name('login');
Route::post('/login', [ProfileController::class, 'login']);

// Admin routes (protected)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ProfileController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/instagram', [ProfileController::class, 'updateInstagram'])->name('instagram.update');
    Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [ProfileController::class, 'logout'])->name('logout');
});
