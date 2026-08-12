<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Livewire\Guru\GuruForm;
use App\Livewire\Guru\GuruTable;
use App\Livewire\Jadwal\JadwalIndex;
use App\Livewire\Santri\SantriForm;
use App\Livewire\Santri\SantriTable;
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

        // Manajemen Santri
        Route::get('/santri', SantriTable::class)->name('santri.index');
        Route::get('/santri/create', SantriForm::class)->name('santri.create');
        Route::get('/santri/{id}/edit', SantriForm::class)->name('santri.edit');

        // Manajemen Guru
        Route::get('/guru', GuruTable::class)->name('guru.index');
        Route::get('/guru/create', GuruForm::class)->name('guru.create');
        Route::get('/guru/{id}/edit', GuruForm::class)->name('guru.edit');

        // Manajemen Jadwal Pelajaran (Admin)
        Route::get('/jadwal', JadwalIndex::class)->name('jadwal.index');
    });

    // === Guru + Admin routes ===
    Route::middleware('role:admin,guru')->group(function () {
        // Presensi & Jadwal (akan diimplementasi di task berikutnya)
    });
});

require __DIR__.'/auth.php';
