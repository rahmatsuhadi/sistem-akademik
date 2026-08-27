<?php

namespace Tests\Feature;

use App\Livewire\PerkembanganFisik\CatatFisik;
use App\Models\Kelas;
use App\Models\PerkembanganFisik;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PerkembanganFisikCatatTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_perkembangan_fisik_catat(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => '1A']);

        $response = $this->actingAs($admin)->get(route('perkembangan-fisik.catat', $kelas));

        $response->assertStatus(200);
        $response->assertSee('Catat Data Fisik - Kelas 1A');
    }

    public function test_catat_fisik_displays_santri_form_inputs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => '1A']);

        $santri = Santri::create([
            'nis' => '1001',
            'nama' => 'Ahmad Santri',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Merdeka',
            'kelas_id' => $kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'MTs',
        ]);

        Livewire::actingAs($admin)
            ->test(CatatFisik::class, ['kelas' => $kelas])
            ->assertSee('Ahmad Santri');
    }

    public function test_bulk_save_upserts_perkembangan_fisik_and_recalculates_bmi(): void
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

        Livewire::actingAs($admin)
            ->test(CatatFisik::class, ['kelas' => $kelas])
            ->set('bulan', 8)
            ->set('tahun', 2026)
            ->set('formData.' . $santri1->id . '.tinggi_badan', 160)
            ->set('formData.' . $santri1->id . '.berat_badan', 50)
            ->set('formData.' . $santri2->id . '.tinggi_badan', 150)
            ->set('formData.' . $santri2->id . '.berat_badan', 60)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('perkembangan_fisik', [
            'santri_id' => $santri1->id,
            'bulan' => 8,
            'tahun' => 2026,
            'tinggi_badan' => 160.0,
            'berat_badan' => 50.0,
            'bmi' => 19.5,
            'status_gizi' => 'Normal',
        ]);

        $this->assertDatabaseHas('perkembangan_fisik', [
            'santri_id' => $santri2->id,
            'bulan' => 8,
            'tahun' => 2026,
            'tinggi_badan' => 150.0,
            'berat_badan' => 60.0,
            'bmi' => 26.7,
            'status_gizi' => 'Gizi Lebih',
        ]);

        // Test Upsert logic (updating existing data)
        Livewire::actingAs($admin)
            ->test(CatatFisik::class, ['kelas' => $kelas])
            ->set('bulan', 8)
            ->set('tahun', 2026)
            ->set('formData.' . $santri1->id . '.tinggi_badan', 160)
            ->set('formData.' . $santri1->id . '.berat_badan', 40)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('perkembangan_fisik', [
            'santri_id' => $santri1->id,
            'bulan' => 8,
            'tahun' => 2026,
            'tinggi_badan' => 160.0,
            'berat_badan' => 40.0,
            'bmi' => 15.6,
            'status_gizi' => 'Gizi Kurang',
        ]);

        $this->assertDatabaseCount('perkembangan_fisik', 2);
    }

    public function test_draft_input_preserved_when_searching(): void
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

        Livewire::actingAs($admin)
            ->test(CatatFisik::class, ['kelas' => $kelas])
            ->set('formData.' . $santri1->id . '.tinggi_badan', 165)
            ->set('formData.' . $santri1->id . '.berat_badan', 55)
            ->set('search', 'Budi')
            ->assertSet('formData.' . $santri1->id . '.tinggi_badan', 165)
            ->assertSet('formData.' . $santri1->id . '.berat_badan', 55);
    }
}
