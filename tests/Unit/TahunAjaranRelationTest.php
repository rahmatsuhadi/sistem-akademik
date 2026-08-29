<?php

namespace Tests\Unit;

use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahunAjaranRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_jadwal_and_presensi_belongs_to_tahun_ajaran(): void
    {
        $ta = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $this->assertTrue(method_exists(Jadwal::class, 'tahunAjaran'));
        $this->assertTrue(method_exists(Presensi::class, 'tahunAjaran'));
    }
}
