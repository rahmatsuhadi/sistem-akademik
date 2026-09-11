<?php

namespace Database\Seeders;

use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        TahunAjaran::updateOrCreate(
            ['tahun' => '2026/2027', 'semester' => 'ganjil'],
            [
                'is_active' => true,
                'tanggal_mulai' => '2026-07-15',
                'tanggal_selesai' => '2026-12-20',
            ]
        );
    }
}
