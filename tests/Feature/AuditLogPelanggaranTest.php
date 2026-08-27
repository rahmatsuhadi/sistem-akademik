<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PelanggaranGuru;
use App\Models\PelanggaranSantri;
use App\Models\Santri;
use App\Services\FileUploadService;
use App\Services\PelanggaranGuruService;
use App\Services\PelanggaranSantriService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AuditLogPelanggaranTest extends TestCase
{
    use RefreshDatabase;

    private PelanggaranSantriService $santriService;
    private PelanggaranGuruService $guruService;

    protected function setUp(): void
    {
        parent::setUp();
        $mockUpload = $this->createMock(FileUploadService::class);
        $this->santriService = new PelanggaranSantriService($mockUpload);
        $this->guruService = new PelanggaranGuruService($mockUpload);
    }

    private function createSantri(): Santri
    {
        $kelas = Kelas::create(['nama' => '7A']);
        return Santri::create([
            'nis' => '12345',
            'nama' => 'Santri Pelanggar',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Test',
            'nama_orang_tua' => 'Orang Tua',
            'nomor_telepon' => '08123456789',
            'satuan_pendidikan' => 'KMI',
            'kelas_umum' => '7',
            'kelas_id' => $kelas->id,
        ]);
    }

    private function createGuru(): Guru
    {
        return Guru::create([
            'nip' => 'G123',
            'nama' => 'Guru Pelanggar',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1985-05-05',
            'alamat' => 'Jl. Guru',
            'kontak' => '08987654321',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengabdian',
        ]);
    }

    public function test_pelanggaran_santri_crud_audit_logs(): void
    {
        $santri = $this->createSantri();

        // Create
        $p = $this->santriService->create([
            'santri_id' => $santri->id,
            'tanggal' => '2026-08-20',
            'pelanggaran' => 'Terlambat Masuk Kelas',
        ]);

        $actCreate = Activity::where('event', AuditAction::CREATE->value)->latest()->first();
        $this->assertEquals('pelanggaran_santri_create', $actCreate->properties['module']);
        $this->assertEquals('Santri Pelanggar', $actCreate->properties['santri_nama']);

        // Update
        $this->santriService->update($p->id, [
            'santri_id' => $santri->id,
            'tanggal' => '2026-08-20',
            'pelanggaran' => 'Terlambat Masuk Kelas (3x)',
        ]);

        $actUpdate = Activity::where('event', AuditAction::UPDATE->value)->latest()->first();
        $this->assertEquals('pelanggaran_santri_update', $actUpdate->properties['module']);
        $this->assertEquals('Terlambat Masuk Kelas (3x)', $actUpdate->properties['pelanggaran']);

        // Delete
        $this->santriService->delete($p->id);

        $actDelete = Activity::where('event', AuditAction::DELETE->value)->latest()->first();
        $this->assertEquals('pelanggaran_santri_delete', $actDelete->properties['module']);
    }

    public function test_pelanggaran_guru_crud_audit_logs(): void
    {
        $guru = $this->createGuru();

        // Create
        $p = $this->guruService->create([
            'guru_id' => $guru->id,
            'tanggal' => '2026-08-20',
            'pelanggaran' => 'Tidak Mengajar Tanpa Izin',
        ]);

        $actCreate = Activity::where('event', AuditAction::CREATE->value)->latest()->first();
        $this->assertEquals('pelanggaran_guru_create', $actCreate->properties['module']);
        $this->assertEquals('Guru Pelanggar', $actCreate->properties['guru_nama']);

        // Update
        $this->guruService->update($p->id, [
            'guru_id' => $guru->id,
            'tanggal' => '2026-08-20',
            'pelanggaran' => 'Tidak Mengajar Tanpa Keterangan',
        ]);

        $actUpdate = Activity::where('event', AuditAction::UPDATE->value)->latest()->first();
        $this->assertEquals('pelanggaran_guru_update', $actUpdate->properties['module']);

        // Delete
        $this->guruService->delete($p->id);

        $actDelete = Activity::where('event', AuditAction::DELETE->value)->latest()->first();
        $this->assertEquals('pelanggaran_guru_delete', $actDelete->properties['module']);
    }

    public function test_audit_description_renders_pelanggaran_text(): void
    {
        $actSantri = Activity::create([
            'log_name' => 'default',
            'description' => 'Menambah data pelanggaran santri',
            'event' => 'create',
            'properties' => [
                'module' => 'pelanggaran_santri_create',
                'santri_nama' => 'Budi',
                'pelanggaran' => 'Bolos Sekolah',
            ],
        ]);

        $viewSantri = $this->blade('<x-audit-description :log="$log" />', ['log' => $actSantri]);
        $viewSantri->assertSee('Mencatat pelanggaran santri');
        $viewSantri->assertSee('Budi');
        $viewSantri->assertSee('Bolos Sekolah');

        $actGuru = Activity::create([
            'log_name' => 'default',
            'description' => 'Menambah data pelanggaran guru',
            'event' => 'create',
            'properties' => [
                'module' => 'pelanggaran_guru_create',
                'guru_nama' => 'Ustadz Ali',
                'pelanggaran' => 'Terlambat Rapat',
            ],
        ]);

        $viewGuru = $this->blade('<x-audit-description :log="$log" />', ['log' => $actGuru]);
        $viewGuru->assertSee('Mencatat pelanggaran guru');
        $viewGuru->assertSee('Ustadz Ali');
        $viewGuru->assertSee('Terlambat Rapat');
    }
}
