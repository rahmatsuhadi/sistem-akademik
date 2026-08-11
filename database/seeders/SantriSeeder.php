<?php

namespace Database\Seeders;

use App\Models\Santri;
use Illuminate\Database\Seeder;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        if (Santri::count() > 0) {
            return;
        }

        $names = [
            'Ahmad Fauzi',
            'Muhammad Rizki',
            'Abdullah Hasan',
            'Fathur Rahman',
            'Umar Syaifullah',
            'Ali Mustofa',
            'Hasan Basri',
            'Zainal Abidin',
        ];

        foreach ($names as $i => $name) {
            $idx = $i + 1;
            Santri::create([
                'nis' => '20260100' . $idx,
                'nama' => $name,
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => "2008-0{$idx}-15",
                'alamat' => 'Kp. Cijati RT 0' . $idx . ' RW 02, Cianjur',
                'kelas_kmi' => (string) (($idx % 6) + 1),
                'kelas_umum' => ($idx % 2 === 0) ? '9' : '8',
                'satuan_pendidikan' => ($idx % 2 === 0) ? 'SPM Wustho' : 'PKBM Armada',
                'foto' => null,
            ]);
        }
    }
}
