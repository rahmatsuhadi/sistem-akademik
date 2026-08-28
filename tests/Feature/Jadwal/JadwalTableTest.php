<?php

namespace Tests\Feature\Jadwal;

use App\Livewire\Jadwal\JadwalTable;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\JadwalKelas;
use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class JadwalTableTest extends TestCase
{
    use RefreshDatabase;

    public function test_jadwal_table_renders_successfully_and_defaults_to_first_kelas_and_senin()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas1 = Kelas::create(['nama' => 'Kelas 7A']);
        $kelas2 = Kelas::create(['nama' => 'Kelas 8A']);

        $kbm = Kbm::create([
            'nama' => 'Jam ke-1',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '07:40:00',
        ]);

        $userGuru = User::factory()->create(['role' => User::ROLE_GURU]);
        $guru = Guru::create([
            'user_id' => $userGuru->id,
            'nip' => '19900101202001',
            'nama' => 'Ustadz Ahmad',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '08123456789',
            'pendidikan' => 'S1 Pendidikan Islam',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengajaran',
        ]);

        $jadwal1 = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'IPA',
            'buku' => 'Safinatun Najah',
            'guru_id' => $guru->id,
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal1->id, 'kelas_id' => $kelas1->id]);

        $jadwal2 = Jadwal::create([
            'hari' => 'Selasa',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'IPS',
            'buku' => 'Jurumiyah',
            'guru_id' => $guru->id,
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal2->id, 'kelas_id' => $kelas1->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas1->id])
            ->assertSet('selectedKelasId', $kelas1->id)
            ->assertSet('activeHari', 'Senin')
            ->assertSee('Kelas 7A')
            ->assertSee('IPA')
            ->assertSee('Safinatun Najah')
            ->assertSee('Ustadz Ahmad')
            ->assertDontSee('IPS');
    }

    public function test_can_switch_hari_tab()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam ke-1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        $jadwal1 = Jadwal::create([
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'IPA',
            'guru_id' => null,
            'pengajar_label' => 'Ustadz Ali',
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal1->id, 'kelas_id' => $kelas->id]);

        $jadwal2 = Jadwal::create([
            'hari' => 'Selasa',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Akidah',
            'guru_id' => null,
            'pengajar_label' => 'Ustadz Ali',
        ]);
        JadwalKelas::create(['jadwal_id' => $jadwal2->id, 'kelas_id' => $kelas->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas->id])
            ->assertSee('IPA')
            ->call('setHari', 'Selasa')
            ->assertSet('activeHari', 'Selasa')
            ->assertSee('Akidah')
            ->assertDontSee('IPA');
    }

    public function test_can_filter_by_kelas_select()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas1 = Kelas::create(['nama' => 'Kelas 7A']);
        $kelas2 = Kelas::create(['nama' => 'Kelas 8A']);
        $kbm = Kbm::create(['nama' => 'Jam ke-1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        $j1 = Jadwal::create(['hari' => 'Senin', 'kbm_id' => $kbm->id, 'mata_pelajaran' => 'IPA']);
        JadwalKelas::create(['jadwal_id' => $j1->id, 'kelas_id' => $kelas1->id]);

        $j2 = Jadwal::create(['hari' => 'Senin', 'kbm_id' => $kbm->id, 'mata_pelajaran' => 'Hadits']);
        JadwalKelas::create(['jadwal_id' => $j2->id, 'kelas_id' => $kelas2->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas1->id])
            ->assertSee('IPA')
            ->assertDontSee('Hadits')
            ->set('selectedKelasId', $kelas2->id)
            ->assertSee('Hadits')
            ->assertDontSee('IPA');
    }

    public function test_can_filter_by_search_input()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas->id])
            ->set('search', 'NonExistentSubject123')
            ->assertSet('search', 'NonExistentSubject123')
            ->call('resetFilters')
            ->assertSet('search', '');
    }

    public function test_can_create_jadwal_and_overwrite_existing_slot_for_same_kelas_and_hari()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam ke-1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        // Set jadwal awal
        $jAwal = Jadwal::create(['hari' => 'Senin', 'kbm_id' => $kbm->id, 'mata_pelajaran' => 'Fiqih Lama']);
        JadwalKelas::create(['jadwal_id' => $jAwal->id, 'kelas_id' => $kelas->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas->id])
            ->call('openCreateModal', $kbm->id)
            ->assertSet('showModal', true)
            ->set('formHari', 'Senin')
            ->set('formKbmId', $kbm->id)
            ->set('formMataPelajaran', 'Hadits Baru')
            ->set('formBuku', 'Arba-in')
            ->set('pengajarType', 'text')
            ->set('formPengajarLabel', 'Ustadz Umar')
            ->set('formKelasIds', [$kelas->id])
            ->call('save')
            ->assertSet('showModal', false)
            ->assertSee('Hadits Baru')
            ->assertDontSee('Fiqih Lama');

        $this->assertDatabaseHas('jadwal', [
            'hari' => 'Senin',
            'kbm_id' => $kbm->id,
            'mata_pelajaran' => 'Hadits Baru',
            'pengajar_label' => 'Ustadz Umar',
        ]);
    }

    public function test_can_edit_existing_jadwal()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam ke-1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        $jadwal = \App\Models\Jadwal::create(['hari' => 'Senin', 'kbm_id' => $kbm->id, 'mata_pelajaran' => 'Fiqih', 'pengajar_label' => 'Ustadz Testing']);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas->id])
            ->call('openEditModal', $jadwal->id)
            ->assertSet('showModal', true)
            ->assertSet('formMataPelajaran', 'Fiqih')
            ->set('formMataPelajaran', 'Fiqih Edit Unique')
            ->call('save')
            ->assertSet('showModal', false);

        $this->assertDatabaseHas('jadwal', [
            'id' => $jadwal->id,
            'mata_pelajaran' => 'Fiqih Edit Unique',
        ]);
    }

    public function test_can_delete_jadwal()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam ke-1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        $jadwal = Jadwal::create(['hari' => 'Senin', 'kbm_id' => $kbm->id, 'mata_pelajaran' => 'Tauhid']);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['kelasId' => $kelas->id])
            ->assertSee('Tauhid')
            ->call('deleteJadwal', $jadwal->id)
            ->assertDontSee('Tauhid');

        $this->assertDatabaseMissing('jadwal', ['id' => $jadwal->id]);
    }

    public function test_jadwal_table_displays_status_waktu()
    {
        \Carbon\Carbon::setTestNow(\Carbon\Carbon::createFromTime(7, 15, 0));

        $user = User::factory()->create(['role' => 'admin']);
        $kelas = Kelas::create(['nama' => 'Kelas 7A']);
        $kbm = Kbm::create(['nama' => 'Jam ke-1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '07:40:00']);

        $jadwal = Jadwal::create(['hari' => 'Senin', 'kbm_id' => $kbm->id, 'mata_pelajaran' => 'Nahwu']);
        JadwalKelas::create(['jadwal_id' => $jadwal->id, 'kelas_id' => $kelas->id]);

        Livewire::actingAs($user)
            ->test(JadwalTable::class, ['selectedKelasId' => $kelas->id])
            ->assertSee('SEDANG BERLANGSUNG');

        \Carbon\Carbon::setTestNow();
    }
}

