<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard — role-based view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (dihapus karena tidak dipakai)

    // === Admin-only routes ===
    Route::middleware('admin')->group(function () {
        // Kelola User & Role
        Route::resource('users', UserController::class)->except(['show']);
    });

    // === Guru + Admin routes ===
    Route::middleware('role:admin,guru')->group(function () {
        // Presensi & Jadwal (akan diimplementasi di task berikutnya)
    });
});

require __DIR__.'/auth.php';
