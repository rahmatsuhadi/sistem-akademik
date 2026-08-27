<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\PerkembanganFisik;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use App\Livewire\PerkembanganFisik\LihatFisik;

class PerkembanganFisikLihatTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_perkembangan_fisik_lihat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => '1A']);

        $response = $this->actingAs($admin)->get(route('perkembangan-fisik.lihat', $kelas->id));

        $response->assertStatus(200);
        $response->assertSee('Kelas 1A');
    }

    public function test_lihat_fisik_displays_santri_and_filter_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => '1A']);

        $santri1 = Santri::create([
            'nis' => '1001',
            'nama' => 'Ahmad Santri',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Merdeka',
            'kelas_id' => $kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'MTs',
        ]);

        $santri2 = Santri::create([
            'nis' => '1002',
            'nama' => 'Budi Santri',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2010-02-02',
            'alamat' => 'Jl. Sudirman',
            'kelas_id' => $kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'MTs',
        ]);

        $currentYear = (int) date('Y');

        PerkembanganFisik::create([
            'santri_id' => $santri1->id,
            'bulan' => 8,
            'tahun' => $currentYear,
            'tinggi_badan' => 160.0,
            'berat_badan' => 50.0,
            'bmi' => 19.5,
            'status_gizi' => 'Normal',
        ]);

        Livewire::actingAs($admin)
            ->test(LihatFisik::class, ['kelas' => $kelas])
            ->set('bulan', 8)
            ->set('tahun', $currentYear)
            ->assertSee('Ahmad Santri')
            ->assertSee('Budi Santri')
            ->assertSee('160')
            ->assertSee('Normal');
    }

    public function test_search_filter_filters_santri_by_nama_or_nis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => '1A']);

        Santri::create([
            'nis' => '1001',
            'nama' => 'Ahmad Santri',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Merdeka',
            'kelas_id' => $kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'MTs',
        ]);

        Santri::create([
            'nis' => '1002',
            'nama' => 'Budi Santri',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2010-02-02',
            'alamat' => 'Jl. Sudirman',
            'kelas_id' => $kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'MTs',
        ]);

        Livewire::actingAs($admin)
            ->test(LihatFisik::class, ['kelas' => $kelas])
            ->set('search', 'Ahmad')
            ->assertSee('Ahmad Santri')
            ->assertDontSee('Budi Santri');
    }
}
