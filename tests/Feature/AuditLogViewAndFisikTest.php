<?php

namespace Tests\Feature;

use App\Enums\AuditAction;
use App\Livewire\PerkembanganFisik\CatatFisik;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AuditLogViewAndFisikTest extends TestCase
{
    use RefreshDatabase;

    public function test_catat_fisik_records_bulk_audit_log(): void
    {
        $user = User::factory()->create();
        $kelas = Kelas::create(['nama' => '7A']);
        $santri = Santri::create([
            'nis' => '12345',
            'nama' => 'Santri Test',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jl. Test',
            'nama_orang_tua' => 'Orang Tua Test',
            'nomor_telepon' => '08123456789',
            'satuan_pendidikan' => 'KMI',
            'kelas_umum' => '7',
            'kelas_id' => $kelas->id,
        ]);

        $this->actingAs($user);

        Livewire::test(CatatFisik::class, ['kelas' => $kelas])
            ->set('bulan', 8)
            ->set('tahun', 2026)
            ->set("form.formData.{$santri->id}.tinggi_badan", 150)
            ->set("form.formData.{$santri->id}.berat_badan", 45)
            ->call('save');

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Kelas::class,
            'subject_id' => $kelas->id,
            'event' => AuditAction::BULK_CREATE->value,
        ]);

        $activity = Activity::latest()->first();
        $this->assertEquals('perkembangan_fisik_bulk', $activity->properties['module']);
        $this->assertEquals(1, $activity->properties['count']);
        $this->assertEquals(8, $activity->properties['bulan']);
        $this->assertEquals(2026, $activity->properties['tahun']);
    }

    public function test_audit_description_blade_component_renders_human_readable_text(): void
    {
        $activity = Activity::create([
            'log_name' => 'default',
            'description' => 'Mencatat/Update perkembangan fisik massal',
            'event' => 'bulk_update',
            'properties' => [
                'module' => 'perkembangan_fisik_bulk',
                'count' => 5,
                'bulan' => 8,
                'tahun' => 2026,
            ],
        ]);

        $view = $this->blade('<x-audit-description :log="$log" />', ['log' => $activity]);

        $view->assertSee('Mencatat perkembangan');
        $view->assertSee('5');
        $view->assertSee('Agustus');
        $view->assertSee('2026');
    }
}
