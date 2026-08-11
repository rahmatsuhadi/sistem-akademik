<?php

namespace Database\Seeders;

use App\Services\JadwalService;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $jadwalService = app(JadwalService::class);

        // --- Data Sampel Hari Senin (Dari Gambar Jadwal) ---

        // 1. Kelas 1B
        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 1',
            'mata_pelajaran' => 'ISTIMA KALAM',
            'buku' => 'ISMA WA TAKALLAM',
            'pengajar_label' => 'MUJID NASYITH MURTADLO',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 2',
            'mata_pelajaran' => 'ISTIMA KALAM',
            'buku' => 'ISMA WA TAKALLAM',
            'pengajar_label' => 'MUJID NASYITH MURTADLO',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 3',
            'mata_pelajaran' => 'QIROAH KITABAH',
            'buku' => 'DURUSULLUGHOH',
            'pengajar_label' => 'ARUNA ARAKA',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 4',
            'mata_pelajaran' => 'QIROAH KITABAH',
            'buku' => 'DURUSULLUGHOH',
            'pengajar_label' => 'ARUNA ARAKA',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 5',
            'mata_pelajaran' => 'TARJAMAH',
            'buku' => 'MUTHOLAAH',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 6',
            'mata_pelajaran' => 'KITABAH',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 7',
            'mata_pelajaran' => 'MATEMATIKA / IPA',
            'buku' => 'ARITMATIKA DASAR',
            'pengajar_label' => 'BUNDA',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 8',
            'mata_pelajaran' => 'MATEMATIKA / IPA',
            'buku' => 'ARITMATIKA DASAR',
            'pengajar_label' => 'BUNDA',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'IDHOFAH 1',
            'mata_pelajaran' => 'IMLA',
            'buku' => 'MUHADATSAH',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'IDHOFAH 2',
            'mata_pelajaran' => 'KHOT',
            'buku' => 'NASKHI',
            'pengajar_label' => 'AYAH',
        ], ['1B']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'BELAJAR MALAM',
            'mata_pelajaran' => 'B. INDONESIA',
            'buku' => 'ULANG PELAJARAN',
            'pengajar_label' => 'WALI KELAS',
        ], ['1B']);

        // 2. Kelas Gabungan 2B-3E
        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 1',
            'mata_pelajaran' => 'MATEMATIKA / IPA',
            'buku' => 'ARITMATIKA DASAR',
            'pengajar_label' => 'BUNDA',
        ], ['2B', '3E']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 2',
            'mata_pelajaran' => 'MATEMATIKA / IPA',
            'buku' => 'ARITMATIKA DASAR',
            'pengajar_label' => 'BUNDA',
        ], ['2B', '3E']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 3',
            'mata_pelajaran' => 'QOWAID',
            'buku' => 'NAHWU WADHIH 2',
        ], ['2B', '3E']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'KBM 4',
            'mata_pelajaran' => 'ISTIMA',
            'buku' => 'FIQIH WADHIH 2',
        ], ['2B', '3E']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'IDHOFAH 2',
            'mata_pelajaran' => 'KHOT',
            'buku' => 'NASKHI',
            'pengajar_label' => 'AYAH',
        ], ['2B', '3E']);

        $jadwalService->create([
            'hari' => 'Senin',
            'kbm_ke' => 'BELAJAR MALAM',
            'mata_pelajaran' => 'MUWAJAHAH',
            'buku' => 'ULANG PELAJARAN',
            'pengajar_label' => 'WALI KELAS',
        ], ['2B', '3E']);
    }
}
