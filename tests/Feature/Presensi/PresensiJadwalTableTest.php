<?php

namespace Tests\Feature\Presensi;

use App\Livewire\Presensi\PresensiJadwalTable;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\JadwalKelas;
use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PresensiJadwalTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_presensi_jadwal_page_is_accessible_by_admin_and_guru()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $guruUser = User::factory()->create(['role' => User::ROLE_GURU]);

        $this->actingAs($admin)
            ->get(route('presensi.index'))
            ->assertOk();

        $this->actingAs($guruUser)
            ->get(route('presensi.index'))
            ->assertOk();
    }

    public function test_admin_can_see_and_access_all_schedules()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam 1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        $jadwal = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Fiqih',
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        Livewire::actingAs($admin)
            ->test(PresensiJadwalTable::class)
            ->set('activeHari', 'Senin')
            ->assertSee('Fiqih')
            ->assertSee('Absen Sekarang');
    }

    public function test_guru_can_only_click_absen_for_their_own_schedule()
    {
        $guruUser1 = User::factory()->create(['role' => User::ROLE_GURU]);
        $guru1 = Guru::create([
            'user_id' => $guruUser1->id,
            'nip' => '10101',
            'nama' => 'Ustadz Ahmad',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Solo',
            'kontak' => '081',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengajaran',
        ]);

        $guruUser2 = User::factory()->create(['role' => User::ROLE_GURU]);
        $guru2 = Guru::create([
            'user_id' => $guruUser2->id,
            'nip' => '10102',
            'nama' => 'Ustadz Mahmud',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Solo',
            'kontak' => '082',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengajaran',
        ]);

        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam 1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        // Jadwal guru 1
        $jadwal1 = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Nahwu',
            'guru_id' => $guru1->id,
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal1->id, 'kelas_id' => $kelas->id]);

        // Guru 1 acts as user -> should see "Absen Sekarang" for Nahwu
        Livewire::actingAs($guruUser1)
            ->test(PresensiJadwalTable::class)
            ->set('activeHari', 'Senin')
            ->assertSee('Nahwu')
            ->assertSee('Absen Sekarang');

        // Guru 2 acts as user -> should see "Lihat Detail" instead of "Absen Sekarang" for Nahwu
        Livewire::actingAs($guruUser2)
            ->test(PresensiJadwalTable::class)
            ->set('activeHari', 'Senin')
            ->assertSee('Nahwu')
            ->assertSee('Lihat Detail');
    }
}
