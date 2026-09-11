<?php

namespace Tests\Feature;

use App\Models\AnggotaKelas;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\MutasiKelasService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MutasiKelasTest extends TestCase
{
    use RefreshDatabase;

    protected MutasiKelasService $service;
    protected TahunAjaran $ta;
    protected Kelas $kelasA;
    protected Kelas $kelasB;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(MutasiKelasService::class);

        $this->ta = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
            'tanggal_mulai' => '2026-07-15',
            'tanggal_selesai' => '2026-12-20',
        ]);

        $this->kelasA = Kelas::create(['nama' => '7A']);
        $this->kelasB = Kelas::create(['nama' => '7B']);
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

    public function test_pindah_kelas_single_santri(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $santri = $this->createSantri('Ahmad', '101', $this->kelasA->id);

        $oldRecord = AnggotaKelas::create([
            'santri_id' => $santri->id,
            'kelas_id' => $this->kelasA->id,
            'tahun_ajaran_id' => $this->ta->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-07-15',
        ]);

        $tanggalEfektif = '2026-09-15';
        $result = $this->service->pindahKelas($santri->id, $this->kelasB->id, $tanggalEfektif, 'Penyesuaian rombel');

        $this->assertTrue($result);

        // Old record should be closed
        $oldRecord->refresh();
        $this->assertSame('pindah', $oldRecord->status);
        $this->assertSame('2026-09-14', $oldRecord->tanggal_selesai->toDateString());

        // New record should be active
        $newRecord = AnggotaKelas::where('santri_id', $santri->id)
            ->where('kelas_id', $this->kelasB->id)
            ->where('tahun_ajaran_id', $this->ta->id)
            ->first();

        $this->assertNotNull($newRecord);
        $this->assertSame('aktif', $newRecord->status);
        $this->assertSame('2026-09-15', $newRecord->tanggal_mulai->toDateString());
        $this->assertSame('Penyesuaian rombel', $newRecord->alasan);

        // Pointer in santri table synced
        $this->assertSame($this->kelasB->id, $santri->fresh()->kelas_id);

        // Audit log created
        $this->assertDatabaseHas('activity_log', [
            'subject_id' => $newRecord->id,
            'subject_type' => AnggotaKelas::class,
        ]);
    }

    public function test_pindah_kelas_batch(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $s1 = $this->createSantri('Santri 1', '1001', $this->kelasA->id);
        $s2 = $this->createSantri('Santri 2', '1002', $this->kelasA->id);

        foreach ([$s1, $s2] as $s) {
            AnggotaKelas::create([
                'santri_id' => $s->id,
                'kelas_id' => $this->kelasA->id,
                'tahun_ajaran_id' => $this->ta->id,
                'status' => 'aktif',
                'tanggal_mulai' => '2026-07-15',
            ]);
        }

        $tanggalEfektif = '2026-09-20';
        $count = $this->service->pindahKelasBatch([$s1->id, $s2->id], $this->kelasB->id, $tanggalEfektif, 'Pindah rombel massal');

        $this->assertSame(2, $count);

        $this->assertSame($this->kelasB->id, $s1->fresh()->kelas_id);
        $this->assertSame($this->kelasB->id, $s2->fresh()->kelas_id);

        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s1->id,
            'kelas_id' => $this->kelasB->id,
            'status' => 'aktif',
        ]);
        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $s2->id,
            'kelas_id' => $this->kelasB->id,
            'status' => 'aktif',
        ]);
    }

    public function test_cannot_move_to_same_class(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $santri = $this->createSantri('Ahmad', '101', $this->kelasA->id);

        AnggotaKelas::create([
            'santri_id' => $santri->id,
            'kelas_id' => $this->kelasA->id,
            'tahun_ajaran_id' => $this->ta->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-07-15',
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Santri sudah terdaftar di kelas tujuan tersebut.');

        $this->service->pindahKelas($santri->id, $this->kelasA->id, '2026-09-15');
    }
}
