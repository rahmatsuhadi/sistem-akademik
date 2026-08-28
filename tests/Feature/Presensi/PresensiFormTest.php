<?php

namespace Tests\Feature\Presensi;

use App\Livewire\Presensi\PresensiForm;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\JadwalKelas;
use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Santri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PresensiFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_presensi_form_page_renders_with_schedule_info_and_santri_list()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $kelas = Kelas::create(['nama' => '11-B']);
        $kbm = Kbm::create(['nama' => 'Jam 1', 'jam_mulai' => '08:00:00', 'jam_selesai' => '09:30:00']);

        $jadwal = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Tafsir Jalalain',
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        $santri1 = Santri::create([
            'nama' => 'Ahmad Fauzi',
            'nis' => '20260112',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Surakarta',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);
        $santri2 = Santri::create([
            'nama' => 'M. Rayhan',
            'nis' => '20260401',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Surakarta',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);


        $this->actingAs($admin)
            ->get(route('presensi.input', $jadwal->id))
            ->assertOk();

        Livewire::actingAs($admin)
            ->test(PresensiForm::class, ['jadwalId' => $jadwal->id])
            ->assertSee('Tafsir Jalalain')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('M. Rayhan')
            ->assertSet('statuses.' . $santri1->id, 'H')
            ->assertSet('statuses.' . $santri2->id, 'H');
    }

    public function test_loads_existing_presensi_data_for_today_if_present()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $kelas = Kelas::create(['nama' => '11-B']);
        $kbm = Kbm::create(['nama' => 'Jam 1', 'jam_mulai' => '08:00:00', 'jam_selesai' => '09:30:00']);

        $jadwal = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Tafsir Jalalain',
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        $santri1 = Santri::create([
            'nama' => 'Ahmad Fauzi',
            'nis' => '20260112',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Surakarta',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);
        $santri2 = Santri::create([
            'nama' => 'M. Rayhan',
            'nis' => '20260401',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Surakarta',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);


        // Existing attendance today
        Presensi::create([
            'santri_id' => $santri1->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::today()->toDateString(),
            'status' => 'H',
        ]);
        Presensi::create([
            'santri_id' => $santri2->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::today()->toDateString(),
            'status' => 'A',
        ]);

        Livewire::actingAs($admin)
            ->test(PresensiForm::class, ['jadwalId' => $jadwal->id])
            ->assertSet('statuses.' . $santri1->id, 'H')
            ->assertSet('statuses.' . $santri2->id, 'A');
    }

    public function test_can_batch_save_and_update_attendance_records()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $kelas = Kelas::create(['nama' => '11-B']);
        $kbm = Kbm::create(['nama' => 'Jam 1', 'jam_mulai' => '08:00:00', 'jam_selesai' => '09:30:00']);

        $jadwal = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Tafsir Jalalain',
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        $santri1 = Santri::create([
            'nama' => 'Ahmad Fauzi',
            'nis' => '20260112',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Surakarta',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);
        $santri2 = Santri::create([
            'nama' => 'M. Rayhan',
            'nis' => '20260401',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Surakarta',
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
            'kelas_id' => $kelas->id,
            'status' => 'aktif',
        ]);

        Livewire::actingAs($admin)
            ->test(PresensiForm::class, ['jadwalId' => $jadwal->id])
            ->call('setStatus', $santri1->id, 'H')
            ->call('setStatus', $santri2->id, 'S')
            ->call('save')
            ->assertSee('Data presensi berhasil disimpan.');

        $this->assertDatabaseHas('presensi', [
            'santri_id' => $santri1->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::today()->toDateString(),
            'status' => 'H',
        ]);

        $this->assertDatabaseHas('presensi', [
            'santri_id' => $santri2->id,
            'jadwal_id' => $jadwal->id,
            'tanggal' => Carbon::today()->toDateString(),
            'status' => 'S',
        ]);
    }
}

