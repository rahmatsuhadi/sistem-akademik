<?php

namespace Tests\Feature;

use App\Models\AnggotaKelas;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\KenaikanKelasService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KenaikanKelasTest extends TestCase
{
    use RefreshDatabase;

    protected KenaikanKelasService $service;
    protected TahunAjaran $taGenap;
    protected TahunAjaran $taGanjilBaru;
    protected Kelas $kelas7A;
    protected Kelas $kelas8A;
    protected Kelas $kelas8B;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(KenaikanKelasService::class);

        $this->taGenap = TahunAjaran::create([
            'tahun' => '2025/2026',
            'semester' => 'genap',
            'is_active' => true,
            'tanggal_mulai' => '2026-01-10',
            'tanggal_selesai' => '2026-06-20',
        ]);

        $this->taGanjilBaru = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => false,
            'tanggal_mulai' => '2026-07-15',
            'tanggal_selesai' => '2026-12-20',
        ]);

        $this->kelas7A = Kelas::create(['nama' => '7A']);
        $this->kelas8A = Kelas::create(['nama' => '8A']);
        $this->kelas8B = Kelas::create(['nama' => '8B']);
    }

    protected function createSantri(string $nama, string $nis, int $kelasId): Santri
    {
        return Santri::create([
            'nama' => $nama,
            'nis' => $nis,
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2012-01-01',
            'alamat' => 'Solo',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelasId,
        ]);
    }

    public function test_get_santri_for_promotion(): void
    {
        $s1 = $this->createSantri('Santri 1', '1001', $this->kelas7A->id);
        $s2 = $this->createSantri('Santri 2', '1002', $this->kelas7A->id);

        AnggotaKelas::create([
            'santri_id' => $s1->id,
            'kelas_id' => $this->kelas7A->id,
            'tahun_ajaran_id' => $this->taGenap->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-01-10',
        ]);

        AnggotaKelas::create([
            'santri_id' => $s2->id,
            'kelas_id' => $this->kelas7A->id,
            'tahun_ajaran_id' => $this->taGenap->id,
            'status' => 'keluar',
            'tanggal_mulai' => '2026-01-10',
            'tanggal_selesai' => '2026-03-01',
        ]);

        $list = $this->service->getSantriForPromotion($this->kelas7A->id, $this->taGenap->id);

        $this->assertCount(1, $list);
        $this->assertSame($s1->id, $list->first()->santri_id);
    }

    public function test_bulk_promotion_handles_promotion_repetition_graduation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $s1 = $this->createSantri('Santri Naik', '1001', $this->kelas7A->id);
        $s2 = $this->createSantri('Santri Tinggal', '1002', $this->kelas7A->id);
        $s3 = $this->createSantri('Santri Lulus', '1003', $this->kelas7A->id);

        foreach ([$s1, $s2, $s3] as $s) {
            AnggotaKelas::create([
                'santri_id' => $s->id,
                'kelas_id' => $this->kelas7A->id,
                'tahun_ajaran_id' => $this->taGenap->id,
                'status' => 'aktif',
                'tanggal_mulai' => '2026-01-10',
            ]);
        }

        $actions = [
            [
                'santri_id' => $s1->id,
                'action' => 'naik',
                'target_kelas_id' => $this->kelas8A->id,
                'catatan' => 'Naik ke 8A',
            ],
            [
                'santri_id' => $s2->id,
                'action' => 'tinggal',
                'target_kelas_id' => $this->kelas7A->id,
                'catatan' => 'Tinggal di 7A',
            ],
            [
                'santri_id' => $s3->id,
                'action' => 'lulus',
                'target_kelas_id' => null,
                'catatan' => 'Lulus',
            ],
        ];

        $result = $this->service->processBulkPromotion(
            $this->kelas7A->id,
            $this->taGenap->id,
            $this->taGanjilBaru->id,
            $actions
        );

        $this->assertTrue($result['success']);
        $this->assertSame(3, $result['total_processed']);

        // Check source records closed
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s1->id,
            'tahun_ajaran_id' => $this->taGenap->id,
            'status' => 'naik',
        ]);
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s2->id,
            'tahun_ajaran_id' => $this->taGenap->id,
            'status' => 'tinggal',
        ]);
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s3->id,
            'tahun_ajaran_id' => $this->taGenap->id,
            'status' => 'lulus',
        ]);

        // Check target records created for s1 & s2
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s1->id,
            'kelas_id' => $this->kelas8A->id,
            'tahun_ajaran_id' => $this->taGanjilBaru->id,
            'status' => 'aktif',
        ]);
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s2->id,
            'kelas_id' => $this->kelas7A->id,
            'tahun_ajaran_id' => $this->taGanjilBaru->id,
            'status' => 'aktif',
        ]);
        $this->assertDatabaseMissing('anggota_kelases', [
            'santri_id' => $s3->id,
            'tahun_ajaran_id' => $this->taGanjilBaru->id,
        ]);

        // Check pointer updates
        $this->assertSame($this->kelas8A->id, $s1->fresh()->kelas_id);
        $this->assertSame($this->kelas7A->id, $s2->fresh()->kelas_id);
        $this->assertNull($s3->fresh()->kelas_id);

        // Activity log check
        $this->assertDatabaseHas('activity_log', [
            'subject_id' => $this->taGanjilBaru->id,
            'subject_type' => TahunAjaran::class,
        ]);
    }

    public function test_adjust_placement(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $s1 = $this->createSantri('Santri Pindah', '1001', $this->kelas8A->id);

        $anggota = AnggotaKelas::create([
            'santri_id' => $s1->id,
            'kelas_id' => $this->kelas8A->id,
            'tahun_ajaran_id' => $this->taGanjilBaru->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-07-15',
        ]);

        $this->service->revertOrAdjustPlacement($anggota->id, $this->kelas8B->id);

        $this->assertSame($this->kelas8B->id, $anggota->fresh()->kelas_id);
        $this->assertSame($this->kelas8B->id, $s1->fresh()->kelas_id);
    }

    public function test_admin_can_access_kenaikan_kelas_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get(route('kenaikan-kelas.index'));
        $response->assertOk();
        $response->assertSee('Kenaikan Kelas');
    }

    public function test_guru_cannot_access_kenaikan_kelas_page(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $response = $this->actingAs($guru)->get(route('kenaikan-kelas.index'));
        $response->assertForbidden();
    }

    public function test_kelas_service_detects_tingkat_akhir(): void
    {
        $kelas6 = Kelas::create(['nama' => '6']);
        $kelas6B = Kelas::create(['nama' => '6B']);
        $kelas7 = Kelas::create(['nama' => '7A']);

        $kelasService = app(\App\Services\KelasService::class);
        $this->assertTrue($kelasService->isTingkatAkhir($kelas6->id));
        $this->assertTrue($kelasService->isTingkatAkhir($kelas6B->id));
        $this->assertFalse($kelasService->isTingkatAkhir($kelas7->id));
    }

    public function test_livewire_detects_tingkat_akhir_and_sets_default_action_to_lulus(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $kelas6 = Kelas::create(['nama' => '6B']);
        $s1 = $this->createSantri('Santri Akhir', '9999', $kelas6->id);

        AnggotaKelas::create([
            'santri_id' => $s1->id,
            'kelas_id' => $kelas6->id,
            'tahun_ajaran_id' => $this->taGenap->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-01-10',
        ]);

        \Livewire\Livewire::test(\App\Livewire\KenaikanKelas\Index::class)
            ->set('sourceTahunAjaranId', $this->taGenap->id)
            ->set('sourceKelasId', $kelas6->id)
            ->set('targetTahunAjaranId', $this->taGanjilBaru->id)
            ->call('loadSantri')
            ->assertSet('isTingkatAkhir', true)
            ->assertSet('santriRows.0.action', 'lulus');
    }
}
