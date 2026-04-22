<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;

// Halaman Awal
Route::get('/', function () { return redirect()->route('login'); });

// Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Auth (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [WorkoutController::class, 'index'])->name('dashboard');
    Route::post('/workout/store', [WorkoutController::class, 'store'])->name('workout.store');
    Route::patch('/workout/{id}/status', [WorkoutController::class, 'updateStatus'])->name('workout.updateStatus');
    
    // Gunakan POST untuk logout agar lebih aman
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});