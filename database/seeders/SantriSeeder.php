<?php

namespace Database\Seeders;

use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Database\Seeder;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        $kelas1B = Kelas::where('nama', '1B')->first();
        $kelas2B = Kelas::where('nama', '2B')->first();
        $kelas3E = Kelas::where('nama', '3E')->first();

        $defaultKelasId = $kelas1B?->id ?? Kelas::first()?->id;

        $santriData = [
            [
                'nis' => '20260101',
                'nama' => 'Muhammad Rayhan Al-Fatih',
                'tempat_lahir' => 'Surakarta',
                'tanggal_lahir' => '2011-04-12',
                'alamat' => 'Jl. Slamet Riyadi No. 45, Surakarta',
                'nama_orang_tua' => 'Bambang Sutrisno',
                'nomor_telepon' => '08123450001',
                'kelas_umum' => '7',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas1B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260102',
                'nama' => 'Ahmad Fauzi Rahman',
                'tempat_lahir' => 'Boyolali',
                'tanggal_lahir' => '2011-06-25',
                'alamat' => 'Jl. Pandanaran No. 12, Boyolali',
                'nama_orang_tua' => 'Rahman Hakim',
                'nomor_telepon' => '08123450002',
                'kelas_umum' => '7',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas1B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260103',
                'nama' => 'Zubair bin Awwam',
                'tempat_lahir' => 'Karanganyar',
                'tanggal_lahir' => '2011-01-15',
                'alamat' => 'Jl. Lawu No. 88, Karanganyar',
                'nama_orang_tua' => 'Awwam Quraishi',
                'nomor_telepon' => '08123450003',
                'kelas_umum' => '7',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas1B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260104',
                'nama' => 'Hamzah Abdullah',
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '2011-08-19',
                'alamat' => 'Jl. Jenderal Sudirman No. 10, Sukoharjo',
                'nama_orang_tua' => 'Abdullah Mansur',
                'nomor_telepon' => '08123450004',
                'kelas_umum' => '7',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas1B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260201',
                'nama' => 'Bilal Al-Habasyi',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '2010-03-10',
                'alamat' => 'Jl. Pemuda No. 21, Semarang',
                'nama_orang_tua' => 'Rabah Al-Anshari',
                'nomor_telepon' => '08123450005',
                'kelas_umum' => '8',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas2B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260202',
                'nama' => 'Thalhah bin Ubaidillah',
                'tempat_lahir' => 'Klaten',
                'tanggal_lahir' => '2010-09-05',
                'alamat' => 'Jl. Merbabu No. 14, Klaten',
                'nama_orang_tua' => 'Ubaidillah Karim',
                'nomor_telepon' => '08123450006',
                'kelas_umum' => '8',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas2B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260203',
                'nama' => 'Saad bin Abi Waqqas',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '2010-11-20',
                'alamat' => 'Jl. Malioboro No. 9, Yogyakarta',
                'nama_orang_tua' => 'Abu Waqqas Malik',
                'nomor_telepon' => '08123450007',
                'kelas_umum' => '8',
                'satuan_pendidikan' => 'SPM Wustho',
                'kelas_id' => $kelas2B?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260301',
                'nama' => 'Ali bin Abi Thalib',
                'tempat_lahir' => 'Surakarta',
                'tanggal_lahir' => '2009-02-14',
                'alamat' => 'Jl. Veteran No. 5, Surakarta',
                'nama_orang_tua' => 'Abu Thalib Hashem',
                'nomor_telepon' => '08123450009',
                'kelas_umum' => '9',
                'satuan_pendidikan' => 'PKBM Armada',
                'kelas_id' => $kelas3E?->id ?? $defaultKelasId,
            ],
            [
                'nis' => '20260302',
                'nama' => 'Usamah bin Zaid',
                'tempat_lahir' => 'Salatiga',
                'tanggal_lahir' => '2009-05-18',
                'alamat' => 'Jl. Diponegoro No. 77, Salatiga',
                'nama_orang_tua' => 'Zaid bin Haritsah',
                'nomor_telepon' => '08123450010',
                'kelas_umum' => '9',
                'satuan_pendidikan' => 'PKBM Armada',
                'kelas_id' => $kelas3E?->id ?? $defaultKelasId,
            ],
        ];

        foreach ($santriData as $item) {
            Santri::updateOrCreate(['nis' => $item['nis']], $item);
        }
    }
}
