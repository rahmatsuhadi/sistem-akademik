<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelanggaranDokumenController;
use App\Http\Controllers\PrestasiDokumenController;
use App\Livewire\AuditLog\AuditLogTable;
use App\Livewire\Guru\GuruForm;
use App\Livewire\Guru\GuruTable;
use App\Livewire\Jadwal\JadwalTable;
use App\Livewire\Kelas\KelasTable;
use App\Livewire\Pelanggaran\Guru\PelanggaranGuruDetail;
use App\Livewire\Pelanggaran\Guru\PelanggaranGuruForm;
use App\Livewire\Pelanggaran\Guru\PelanggaranGuruTable;
use App\Livewire\Pelanggaran\Santri\PelanggaranSantriDetail;
use App\Livewire\Pelanggaran\Santri\PelanggaranSantriForm;
use App\Livewire\Pelanggaran\Santri\PelanggaranSantriTable;
use App\Livewire\PerkembanganFisik\CatatFisik;
use App\Livewire\PerkembanganFisik\LihatFisik;
use App\Livewire\PerkembanganFisik\PerkembanganFisikTable;
use App\Livewire\Presensi\PresensiForm;
use App\Livewire\Presensi\PresensiJadwalTable;
use App\Livewire\Prestasi\PrestasiDetail;
use App\Livewire\Prestasi\PrestasiForm;
use App\Livewire\Prestasi\PrestasiTable;
use App\Livewire\Santri\SantriDetail;
use App\Livewire\Santri\SantriForm;
use App\Livewire\Santri\SantriTable;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

//  Public Access Token Routes
Route::get('/dokumen/prestasi/{token}', [PrestasiDokumenController::class, 'showPublic'])->name('public.prestasi.dokumen');
Route::get('/dokumen/pelanggaran-santri/{token}', [PelanggaranDokumenController::class, 'showSantriPublic'])->name('public.pelanggaran-santri.dokumen');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard — role-based view
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === Admin-only routes ===
    Route::middleware('admin')->group(function () {

        // Manajemen Santri
        Route::get('/santri', SantriTable::class)->name('santri.index');
        Route::get('/santri/create', SantriForm::class)->name('santri.create');
        Route::get('/santri/{id}/detail', SantriDetail::class)->name('santri.show');
        Route::get('/santri/{id}/edit', SantriForm::class)->name('santri.edit');

        // Manajemen Guru
        Route::get('/guru', GuruTable::class)->name('guru.index');
        Route::get('/guru/create', GuruForm::class)->name('guru.create');
        Route::get('/guru/{id}/edit', GuruForm::class)->name('guru.edit');

        // Master Data Kelas & Jadwal
        Route::get('/kelas', KelasTable::class)->name('kelas.index');
        Route::get('/jadwal', JadwalTable::class)->name('jadwal.index');
        Route::get('/tahun-ajaran', \App\Livewire\TahunAjaran\Index::class)->name('tahun-ajaran.index');
        Route::get('/kenaikan-kelas', \App\Livewire\KenaikanKelas\Index::class)->name('kenaikan-kelas.index');

        // Perkembangan Fisik Santri
        Route::get('/perkembangan-fisik', PerkembanganFisikTable::class)->name('perkembangan-fisik.index');
        Route::get('/perkembangan-fisik/{kelas}/lihat', LihatFisik::class)->name('perkembangan-fisik.lihat');
        Route::get('/perkembangan-fisik/{kelas}/catat', CatatFisik::class)->name('perkembangan-fisik.catat');

        // Manajemen Prestasi Santri
        Route::get('/prestasi', PrestasiTable::class)->name('prestasi.index');
        Route::get('/prestasi/create', PrestasiForm::class)->name('prestasi.create');
        Route::get('/prestasi/{id}/detail', PrestasiDetail::class)->name('prestasi.show');
        Route::get('/prestasi/{id}/dokumen', [PrestasiDokumenController::class, 'show'])->name('prestasi.dokumen');
        Route::get('/prestasi/{id}/edit', PrestasiForm::class)->name('prestasi.edit');

        // Manajemen Pelanggaran Santri
        Route::get('/pelanggaran-santri', PelanggaranSantriTable::class)->name('pelanggaran-santri.index');
        Route::get('/pelanggaran-santri/create', PelanggaranSantriForm::class)->name('pelanggaran-santri.create');
        Route::get('/pelanggaran-santri/{id}/detail', PelanggaranSantriDetail::class)->name('pelanggaran-santri.show');
        Route::get('/pelanggaran-santri/{id}/dokumen', [PelanggaranDokumenController::class, 'showSantri'])->name('pelanggaran-santri.dokumen');
        Route::get('/pelanggaran-santri/{id}/edit', PelanggaranSantriForm::class)->name('pelanggaran-santri.edit');

        // Manajemen Pelanggaran Guru
        Route::get('/pelanggaran-guru', PelanggaranGuruTable::class)->name('pelanggaran-guru.index');
        Route::get('/pelanggaran-guru/create', PelanggaranGuruForm::class)->name('pelanggaran-guru.create');
        Route::get('/pelanggaran-guru/{id}/detail', PelanggaranGuruDetail::class)->name('pelanggaran-guru.show');
        Route::get('/pelanggaran-guru/{id}/dokumen', [PelanggaranDokumenController::class, 'showGuru'])->name('pelanggaran-guru.dokumen');
        Route::get('/pelanggaran-guru/{id}/edit', PelanggaranGuruForm::class)->name('pelanggaran-guru.edit');

        // Audit Log
        Route::get('/audit-log', AuditLogTable::class)->name('audit-log.index');
    });

    // === Guru + Admin routes ===
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('/presensi', PresensiJadwalTable::class)->name('presensi.index');
        Route::get('/presensi/{jadwalId}/input', PresensiForm::class)->name('presensi.input');
    });

});

require __DIR__.'/auth.php';
