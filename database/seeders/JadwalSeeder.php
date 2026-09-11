<?php

namespace Database\Seeders;

use App\Services\JadwalService;
use App\Models\Guru;
use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $jadwalService = app(JadwalService::class);
        $activeTa = TahunAjaran::active()->first();
        $guru1 = Guru::first();
        $guru2 = Guru::skip(1)->first() ?? $guru1;

        $kbmMap = Kbm::pluck('id', 'nama');
        $kelasMap = Kelas::pluck('id', 'nama');

        if ($kbmMap->isEmpty() || $kelasMap->isEmpty()) {
            return;
        }

        $k1B = $kelasMap['1B'] ?? $kelasMap->first();
        $k2B = $kelasMap['2B'] ?? $kelasMap->first();
        $k3E = $kelasMap['3E'] ?? $kelasMap->first();

        // 1. Kelas 1B - Senin
        if (isset($kbmMap['KBM 1'])) {
            $jadwalService->create([
                'hari' => 'Senin',
                'kbm_id' => $kbmMap['KBM 1'],
                'mata_pelajaran' => 'ISTIMA KALAM',
                'buku' => 'ISMA WA TAKALLAM',
                'guru_id' => $guru1?->id,
                'tahun_ajaran_id' => $activeTa?->id,
            ], [$k1B]);
        }

        if (isset($kbmMap['KBM 2'])) {
            $jadwalService->create([
                'hari' => 'Senin',
                'kbm_id' => $kbmMap['KBM 2'],
                'mata_pelajaran' => 'QIROAH KITABAH',
                'buku' => 'DURUSULLUGHOH',
                'guru_id' => $guru2?->id,
                'tahun_ajaran_id' => $activeTa?->id,
            ], [$k1B]);
        }

        if (isset($kbmMap['KBM 3'])) {
            $jadwalService->create([
                'hari' => 'Senin',
                'kbm_id' => $kbmMap['KBM 3'],
                'mata_pelajaran' => 'TARJAMAH',
                'buku' => 'MUTHOLAAH',
                'pengajar_label' => 'Ustadz Tamu',
                'tahun_ajaran_id' => $activeTa?->id,
            ], [$k1B]);
        }

        // 2. Kelas Gabungan 2B & 3E - Senin
        if (isset($kbmMap['KBM 1'])) {
            $jadwalService->create([
                'hari' => 'Senin',
                'kbm_id' => $kbmMap['KBM 1'],
                'mata_pelajaran' => 'MATEMATIKA / IPA',
                'buku' => 'ARITMATIKA DASAR',
                'guru_id' => $guru2?->id,
                'tahun_ajaran_id' => $activeTa?->id,
            ], [$k2B, $k3E]);
        }

        if (isset($kbmMap['KBM 2'])) {
            $jadwalService->create([
                'hari' => 'Senin',
                'kbm_id' => $kbmMap['KBM 2'],
                'mata_pelajaran' => 'QOWAID NAHWU',
                'buku' => 'NAHWU WADHIH',
                'guru_id' => $guru1?->id,
                'tahun_ajaran_id' => $activeTa?->id,
            ], [$k2B]);
        }
    }
}
