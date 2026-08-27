<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Models\Kelas;
use App\Models\PrestasiSantri;
use App\Models\Santri;
use App\Services\FileUploadService;
use App\Services\PrestasiSantriService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AuditLogPrestasiTest extends TestCase
{
    use RefreshDatabase;

    private PrestasiSantriService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PrestasiSantriService($this->createMock(FileUploadService::class));
    }

    private function createSantri(): Santri
    {
        $kelas = Kelas::create(['nama' => '7A']);
        return Santri::create([
            'nis' => '12345',
            'nama' => 'Santri Prestasi',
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

    public function test_create_prestasi_logs_activity(): void
    {
        $santri = $this->createSantri();

        $prestasi = $this->service->create([
            'santri_id' => $santri->id,
            'tanggal' => '2026-08-20',
            'prestasi' => 'Juara 1 Lomba Kaligrafi',
            'keterangan' => 'Tingkat Provinsi',
        ]);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => PrestasiSantri::class,
            'subject_id' => $prestasi->id,
            'event' => AuditAction::CREATE->value,
        ]);

        $activity = Activity::latest()->first();
        $this->assertEquals('prestasi_create', $activity->properties['module']);
        $this->assertEquals('Santri Prestasi', $activity->properties['santri_nama']);
        $this->assertEquals('Juara 1 Lomba Kaligrafi', $activity->properties['prestasi']);
    }

    public function test_update_prestasi_logs_activity(): void
    {
        $santri = $this->createSantri();
        $prestasi = $this->service->create([
            'santri_id' => $santri->id,
            'tanggal' => '2026-08-20',
            'prestasi' => 'Juara 1 Lomba Kaligrafi',
        ]);

        $this->service->update($prestasi->id, [
            'santri_id' => $santri->id,
            'tanggal' => '2026-08-20',
            'prestasi' => 'Juara 1 Lomba Kaligrafi Nasional',
        ]);

        $activity = Activity::where('event', AuditAction::UPDATE->value)->latest()->first();
        $this->assertEquals('prestasi_update', $activity->properties['module']);
        $this->assertEquals('Juara 1 Lomba Kaligrafi Nasional', $activity->properties['prestasi']);
    }

    public function test_delete_prestasi_logs_activity(): void
    {
        $santri = $this->createSantri();
        $prestasi = $this->service->create([
            'santri_id' => $santri->id,
            'tanggal' => '2026-08-20',
            'prestasi' => 'Juara 1 Lomba Kaligrafi',
        ]);

        $this->service->delete($prestasi->id);

        $activity = Activity::where('event', AuditAction::DELETE->value)->latest()->first();
        $this->assertEquals('prestasi_delete', $activity->properties['module']);
        $this->assertEquals('Santri Prestasi', $activity->properties['santri_nama']);
    }

    public function test_audit_description_renders_prestasi_dynamic_text(): void
    {
        $activity = Activity::create([
            'log_name' => 'default',
            'description' => 'Menambah data prestasi santri',
            'event' => 'create',
            'properties' => [
                'module' => 'prestasi_create',
                'santri_nama' => 'Ahmad',
                'prestasi' => 'Juara 1 Pidato Bahasa Arab',
            ],
        ]);

        $view = $this->blade('<x-audit-description :log="$log" />', ['log' => $activity]);
        $view->assertSee('Menambahkan prestasi');
        $view->assertSee('Juara 1 Pidato Bahasa Arab');
        $view->assertSee('Ahmad');
    }
}
