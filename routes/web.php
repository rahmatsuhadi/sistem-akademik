<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Guru\GuruForm;
use App\Livewire\Guru\GuruTable;
use App\Livewire\Kelas\KelasForm;
use App\Livewire\Kelas\KelasTable;
use App\Livewire\Presensi\PresensiForm;
use App\Livewire\Presensi\PresensiIndex;
use App\Livewire\Presensi\PresensiRekap;
use App\Livewire\Santri\SantriForm;
use App\Livewire\Santri\SantriTable;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

//  Public Access Token Routes 
Route::get('/dokumen/prestasi/{token}', [\App\Http\Controllers\PrestasiDokumenController::class, 'showPublic'])->name('public.prestasi.dokumen');
Route::get('/dokumen/pelanggaran-santri/{token}', [\App\Http\Controllers\PelanggaranDokumenController::class, 'showSantriPublic'])->name('public.pelanggaran-santri.dokumen');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard — role-based view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === Admin-only routes ===
    Route::middleware('admin')->group(function () {

        // Manajemen Santri
        Route::get('/santri', SantriTable::class)->name('santri.index');
        Route::get('/santri/create', SantriForm::class)->name('santri.create');
        Route::get('/santri/{id}/detail', \App\Livewire\Santri\SantriDetail::class)->name('santri.show');
        Route::get('/santri/{id}/edit', SantriForm::class)->name('santri.edit');

        // Manajemen Guru
        Route::get('/guru', GuruTable::class)->name('guru.index');
        Route::get('/guru/create', GuruForm::class)->name('guru.create');
        Route::get('/guru/{id}/edit', GuruForm::class)->name('guru.edit');

        // Master Data Kelas & Jadwal
        Route::get('/kelas', KelasTable::class)->name('kelas.index');
        Route::get('/jadwal', \App\Livewire\Jadwal\JadwalTable::class)->name('jadwal.index');

        // Perkembangan Fisik Santri
        Route::get('/perkembangan-fisik', \App\Livewire\PerkembanganFisik\PerkembanganFisikTable::class)->name('perkembangan-fisik.index');
        Route::get('/perkembangan-fisik/{kelas}/lihat', \App\Livewire\PerkembanganFisik\LihatFisik::class)->name('perkembangan-fisik.lihat');
        Route::get('/perkembangan-fisik/{kelas}/catat', \App\Livewire\PerkembanganFisik\CatatFisik::class)->name('perkembangan-fisik.catat');

        // Manajemen Prestasi Santri
        Route::get('/prestasi', \App\Livewire\Prestasi\PrestasiTable::class)->name('prestasi.index');
        Route::get('/prestasi/create', \App\Livewire\Prestasi\PrestasiForm::class)->name('prestasi.create');
        Route::get('/prestasi/{id}/detail', \App\Livewire\Prestasi\PrestasiDetail::class)->name('prestasi.show');
        Route::get('/prestasi/{id}/dokumen', [\App\Http\Controllers\PrestasiDokumenController::class, 'show'])->name('prestasi.dokumen');
        Route::get('/prestasi/{id}/edit', \App\Livewire\Prestasi\PrestasiForm::class)->name('prestasi.edit');

        // Manajemen Pelanggaran Santri
        Route::get('/pelanggaran-santri', \App\Livewire\Pelanggaran\Santri\PelanggaranSantriTable::class)->name('pelanggaran-santri.index');
        Route::get('/pelanggaran-santri/create', \App\Livewire\Pelanggaran\Santri\PelanggaranSantriForm::class)->name('pelanggaran-santri.create');
        Route::get('/pelanggaran-santri/{id}/detail', \App\Livewire\Pelanggaran\Santri\PelanggaranSantriDetail::class)->name('pelanggaran-santri.show');
        Route::get('/pelanggaran-santri/{id}/dokumen', [\App\Http\Controllers\PelanggaranDokumenController::class, 'showSantri'])->name('pelanggaran-santri.dokumen');
        Route::get('/pelanggaran-santri/{id}/edit', \App\Livewire\Pelanggaran\Santri\PelanggaranSantriForm::class)->name('pelanggaran-santri.edit');

        // Manajemen Pelanggaran Guru
        Route::get('/pelanggaran-guru', \App\Livewire\Pelanggaran\Guru\PelanggaranGuruTable::class)->name('pelanggaran-guru.index');
        Route::get('/pelanggaran-guru/create', \App\Livewire\Pelanggaran\Guru\PelanggaranGuruForm::class)->name('pelanggaran-guru.create');
        Route::get('/pelanggaran-guru/{id}/detail', \App\Livewire\Pelanggaran\Guru\PelanggaranGuruDetail::class)->name('pelanggaran-guru.show');
        Route::get('/pelanggaran-guru/{id}/dokumen', [\App\Http\Controllers\PelanggaranDokumenController::class, 'showGuru'])->name('pelanggaran-guru.dokumen');
        Route::get('/pelanggaran-guru/{id}/edit', \App\Livewire\Pelanggaran\Guru\PelanggaranGuruForm::class)->name('pelanggaran-guru.edit');

        // Audit Log
        Route::get('/audit-log', \App\Livewire\AuditLog\AuditLogTable::class)->name('audit-log.index');

        // Rekap Presensi (Admin only)
        Route::get('/presensi/rekap', PresensiRekap::class)->name('presensi.rekap');
    });

    // === Guru + Admin routes ===
    Route::middleware('role:admin,guru')->group(function () {
        // Modul Presensi (Open System)
        Route::get('/presensi', PresensiIndex::class)->name('presensi.index');
        Route::get('/presensi/input/{jadwalId}', PresensiForm::class)->name('presensi.input');
    });
});

require __DIR__.'/auth.php';
