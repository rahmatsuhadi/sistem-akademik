<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\PerkembanganFisik;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PerkembanganFisikTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_perkembangan_fisik_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => '1A']);

        $response = $this->actingAs($admin)->get(route('perkembangan-fisik.index'));

        $response->assertStatus(200);
        $response->assertSee('Perkembangan Fisik Santri');
        $response->assertSee('Kelas 1A');
    }

    public function test_perkembangan_fisik_relation_on_santri(): void
    {
        $santri = Santri::create([
            'nis' => '12345',
            'nama' => 'Ahmad',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Merdeka',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'MTs',
        ]);

        $fisik = PerkembanganFisik::create([
            'santri_id' => $santri->id,
            'bulan' => 8,
            'tahun' => 2026,
            'tinggi_badan' => 165.5,
            'berat_badan' => 55.0,
            'bmi' => 20.1,
            'status_gizi' => 'Normal',
        ]);

        $this->assertCount(1, $santri->perkembanganFisik);
        $this->assertEquals(165.5, $santri->perkembanganFisik->first()->tinggi_badan);
    }
}
