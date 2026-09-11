<?php

namespace Database\Seeders;

use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Santri;
use Illuminate\Database\Seeder;

class MasterKelasKbmSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Kelas
        $kelasList = ['1', '2', '3', '4', '5', '6', '1B', '2B', '3E', '4B', '5B', '6B'];
        $guruList = Guru::pluck('id')->all();
        $kelasMap = [];
        foreach ($kelasList as $index => $nama) {
            $waliId = ! empty($guruList) ? $guruList[$index % count($guruList)] : null;
            $k = Kelas::firstOrCreate(
                ['nama' => $nama],
                ['wali_kelas_id' => $waliId]
            );
            if (! $k->wali_kelas_id && $waliId) {
                $k->update(['wali_kelas_id' => $waliId]);
            }
            $kelasMap[$nama] = $k->id;
        }

        // 2. Seed Slot KBM
        $slots = [
            ['nama' => 'KBM 1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00'],
            ['nama' => 'KBM 2', 'jam_mulai' => '07:40:00', 'jam_selesai' => '08:20:00'],
            ['nama' => 'KBM 3', 'jam_mulai' => '08:50:00', 'jam_selesai' => '09:30:00'],
            ['nama' => 'KBM 4', 'jam_mulai' => '09:30:00', 'jam_selesai' => '10:10:00'],
            ['nama' => 'KBM 5', 'jam_mulai' => '10:30:00', 'jam_selesai' => '11:10:00'],
            ['nama' => 'KBM 6', 'jam_mulai' => '11:10:00', 'jam_selesai' => '11:50:00'],
            ['nama' => 'IDHOFAH 1', 'jam_mulai' => '12:30:00', 'jam_selesai' => '13:00:00'],
            ['nama' => 'KBM 7', 'jam_mulai' => '13:30:00', 'jam_selesai' => '14:10:00'],
            ['nama' => 'KBM 8', 'jam_mulai' => '14:10:00', 'jam_selesai' => '14:50:00'],
            ['nama' => 'IDHOFAH 2', 'jam_mulai' => '15:30:00', 'jam_selesai' => '16:00:00'],
            ['nama' => 'BELAJAR MALAM', 'jam_mulai' => '20:30:00', 'jam_selesai' => '21:30:00'],
        ];

        foreach ($slots as $slot) {
            Kbm::firstOrCreate(
                ['nama' => $slot['nama']],
                ['jam_mulai' => $slot['jam_mulai'], 'jam_selesai' => $slot['jam_selesai']]
            );
        }

        // 3. Update data santri yang belum punya kelas_id (acak ke kelas 1-6)
        $santris = Santri::whereNull('kelas_id')->get();
        $basicKelasIds = [
            $kelasMap['1'], $kelasMap['2'], $kelasMap['3'],
            $kelasMap['4'], $kelasMap['5'], $kelasMap['6'],
        ];

        foreach ($santris as $santri) {
            $santri->update([
                'kelas_id' => $basicKelasIds[array_rand($basicKelasIds)],
            ]);
        }
    }
}
