<?php

namespace Tests\Feature;

use App\Models\AnggotaKelas;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\TahunAjaranService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahunAjaranTest extends TestCase
{
    use RefreshDatabase;

    protected TahunAjaranService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(TahunAjaranService::class);
    }

    public function test_get_active_returns_currently_active_period(): void
    {
        $this->assertNull($this->service->getActive());

        $ta = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $active = $this->service->getActive();
        $this->assertNotNull($active);
        $this->assertSame($ta->id, $active->id);
    }

    public function test_activating_period_deactivates_others_and_logs_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $ta1 = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $ta2 = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'genap',
            'is_active' => false,
        ]);

        $result = $this->service->activate($ta2->id, false);
        $this->assertTrue($result);

        $this->assertFalse($ta1->fresh()->is_active);
        $this->assertTrue($ta2->fresh()->is_active);

        $this->assertDatabaseHas('activity_log', [
            'subject_id' => $ta2->id,
            'subject_type' => TahunAjaran::class,
        ]);
    }

    public function test_rollover_from_ganjil_copies_active_anggota_kelas_to_genap(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $ganjil = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
            'tanggal_mulai' => '2026-07-15',
            'tanggal_selesai' => '2026-12-20',
        ]);

        $genap = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'genap',
            'is_active' => false,
            'tanggal_mulai' => '2027-01-10',
            'tanggal_selesai' => '2027-06-20',
        ]);

        $kelasA = Kelas::create(['nama' => '7A']);
        $santri1 = Santri::create([
            'nama' => 'Santri 1',
            'nis' => '1001',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2012-01-01',
            'alamat' => 'Solo',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelasA->id,
        ]);
        $santri2 = Santri::create([
            'nama' => 'Santri 2',
            'nis' => '1002',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2012-01-01',
            'alamat' => 'Solo',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelasA->id,
        ]);

        // santri 1 aktif
        AnggotaKelas::create([
            'santri_id' => $santri1->id,
            'kelas_id' => $kelasA->id,
            'tahun_ajaran_id' => $ganjil->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-07-15',
        ]);

        // santri 2 sudah keluar di semester ganjil
        AnggotaKelas::create([
            'santri_id' => $santri2->id,
            'kelas_id' => $kelasA->id,
            'tahun_ajaran_id' => $ganjil->id,
            'status' => 'keluar',
            'tanggal_mulai' => '2026-07-15',
            'tanggal_selesai' => '2026-09-01',
        ]);

        // Activate genap with autoRollover = true
        $this->service->activate($genap->id, true);

        // Only active santri should be rolled over
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $santri1->id,
            'kelas_id' => $kelasA->id,
            'tahun_ajaran_id' => $genap->id,
            'status' => 'aktif',
        ]);

        $this->assertDatabaseMissing('anggota_kelases', [
            'santri_id' => $santri2->id,
            'tahun_ajaran_id' => $genap->id,
        ]);
    }
}
