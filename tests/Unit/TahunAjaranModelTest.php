<?php

namespace Tests\Unit;

use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahunAjaranModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_one_tahun_ajaran_can_be_active_at_a_time(): void
    {
        $ta1 = TahunAjaran::create([
            'tahun' => '2025/2026',
            'semester' => 'genap',
            'is_active' => true,
        ]);

        $ta2 = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => false,
        ]);

        $ta2->activate();

        $this->assertFalse($ta1->fresh()->is_active);
        $this->assertTrue($ta2->fresh()->is_active);
    }

    public function test_active_scope_returns_active_tahun_ajaran(): void
    {
        TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $active = TahunAjaran::active()->first();

        $this->assertNotNull($active);
        $this->assertEquals('2026/2027', $active->tahun);
    }
}
