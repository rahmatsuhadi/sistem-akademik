<?php

namespace Database\Seeders;

use App\Models\Santri;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $total = 1000;
        $batchSize = 250;
        $data = [];

        $satuanList = ['SPM Wustho', 'PKBM Armada'];
        $now = now();

        for ($i = 1; $i <= $total; $i++) {
            $data[] = [
                'nis' => '2026' . str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                'nama' => $faker->name(),
                'tempat_lahir' => $faker->city(),
                'tanggal_lahir' => $faker->dateTimeBetween('-18 years', '-12 years')->format('Y-m-d'),
                'alamat' => $faker->address(),
                'nama_orang_tua' => $faker->name(),
                'nomor_telepon' => $faker->phoneNumber(),
                'kelas_kmi' => (string) $faker->numberBetween(1, 6),
                'kelas_umum' => (string) $faker->numberBetween(7, 12),
                'satuan_pendidikan' => $faker->randomElement($satuanList),
                'foto' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($data) >= $batchSize) {
                Santri::insert($data);
                $data = [];
            }
        }

        if (!empty($data)) {
            Santri::insert($data);
        }
    }
}

