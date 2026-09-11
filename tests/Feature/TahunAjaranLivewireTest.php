<?php

namespace Tests\Feature;

use App\Livewire\TahunAjaran\Index as TahunAjaranIndex;
use App\Livewire\Jadwal\JadwalTable;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\JadwalService;
use App\Services\PresensiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TahunAjaranLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_tahun_ajaran_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('tahun-ajaran.index'));

        $response->assertOk();
        $response->assertSee('Manajemen Tahun Ajaran');
    }

    public function test_guru_cannot_access_tahun_ajaran_page(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);

        $response = $this->actingAs($guru)->get(route('tahun-ajaran.index'));

        $response->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('tahun-ajaran.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_sidebar_displays_tahun_ajaran_menu_and_badge(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee(route('tahun-ajaran.index'));
        $response->assertSee('TA Belum Aktif');

        $ta = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $responseWithTa = $this->actingAs($admin)->get(route('dashboard'));
        $responseWithTa->assertOk();
        $responseWithTa->assertSee('TA 2026/2027 - Ganjil');
    }

    public function test_admin_can_create_and_activate_tahun_ajaran(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(TahunAjaranIndex::class)
            ->set('tahun', '2026/2027')
            ->set('semester', 'ganjil')
            ->call('save');

        $this->assertDatabaseHas('tahun_ajarans', [
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
        ]);

        $ta = TahunAjaran::where('tahun', '2026/2027')->first();

        Livewire::actingAs($admin)
            ->test(TahunAjaranIndex::class)
            ->call('activate', $ta->id);

        $this->assertTrue($ta->fresh()->is_active);
    }

    public function test_activating_second_period_deactivates_the_first(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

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

        Livewire::actingAs($admin)
            ->test(TahunAjaranIndex::class)
            ->call('activate', $ta2->id);

        $this->assertFalse($ta1->fresh()->is_active);
        $this->assertTrue($ta2->fresh()->is_active);
    }

    public function test_jadwal_and_presensi_automatically_assigned_active_tahun_ajaran(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $ta = TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $kelas = Kelas::create(['nama' => '10-A']);
        $kbm = Kbm::create([
            'nama' => 'Jam 1',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '07:45:00',
        ]);
        $guruUser = User::factory()->create(['role' => 'guru']);
        $guru = Guru::create([
            'user_id' => $guruUser->id,
            'nip' => '1234567890',
            'nama' => 'Ustadz Ahmad',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '081234567890',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengajaran',
        ]);

        // 1. Jadwal via JadwalTable Livewire
        Livewire::actingAs($admin)
            ->test(JadwalTable::class)
            ->set('formHari', 'Senin')
            ->set('formKbmId', $kbm->id)
            ->set('formMataPelajaran', 'Nahwu Dasar')
            ->set('pengajarType', 'guru')
            ->set('formGuruId', $guru->id)
            ->set('formKelasIds', [$kelas->id])
            ->call('save');

        $this->assertDatabaseHas('jadwal', [
            'mata_pelajaran' => 'Nahwu Dasar',
            'tahun_ajaran_id' => $ta->id,
        ]);

        $jadwal = Jadwal::where('mata_pelajaran', 'Nahwu Dasar')->first();

        // 2. Presensi via PresensiService::saveBatch
        $santri = Santri::create([
            'nama' => 'Santri Budi',
            'nis' => '2026111',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Solo',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);

        $presensiService = app(PresensiService::class);
        $presensiService->saveBatch(
            $jadwal->id,
            '2026-09-10',
            $guru->id,
            [$santri->id => 'H'],
            $admin->id
        );

        $this->assertDatabaseHas('presensi', [
            'jadwal_id' => $jadwal->id,
            'santri_id' => $santri->id,
            'status' => 'H',
            'tahun_ajaran_id' => $ta->id,
        ]);
    }

    public function test_cannot_create_duplicate_tahun_ajaran_and_semester(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        Livewire::actingAs($admin)
            ->test(TahunAjaranIndex::class)
            ->set('tahun', '2026/2027')
            ->set('semester', 'ganjil')
            ->call('save')
            ->assertHasErrors(['tahun' => 'unique']);

        $this->assertSame(1, TahunAjaran::where('tahun', '2026/2027')->where('semester', 'ganjil')->count());
    }
}
