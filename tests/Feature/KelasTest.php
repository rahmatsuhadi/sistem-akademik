<?php

namespace Tests\Feature;

use App\Livewire\Kelas\KelasTable;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KelasTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Guru $guru;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->guru = Guru::create([
            'nip' => '19850101201501',
            'nama' => 'Ustadz Wali Kelas',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1985-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '08123456789',
            'pendidikan' => 'S1 Pendidikan',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'KMI',
        ]);
    }

    public function test_guest_cannot_access_kelas_routes(): void
    {
        $this->get(route('kelas.index'))->assertRedirect(route('login'));
    }

    public function test_kelas_table_can_render_data(): void
    {
        Kelas::create([
            'nama' => '1-A KMI',
            'wali_kelas_id' => $this->guru->id,
        ]);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->assertSee('1-A KMI')
            ->assertSee('Ustadz Wali Kelas');
    }

    public function test_kelas_table_filter_search(): void
    {
        Kelas::create(['nama' => '1-A KMI']);
        Kelas::create(['nama' => '2-B KMI']);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->set('search', '1-A')
            ->assertSee('1-A KMI')
            ->assertDontSee('2-B KMI');
    }

    public function test_kelas_table_reset_filters(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->set('search', '1-A')
            ->call('resetFilters')
            ->assertSet('search', '');
    }

    public function test_open_create_modal_resets_form(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('openCreateModal')
            ->assertSet('showFormModal', true)
            ->assertSet('isEdit', false)
            ->assertSet('editingId', null)
            ->assertSet('nama', '')
            ->assertSet('wali_kelas_id', null);
    }

    public function test_open_edit_modal_populates_data(): void
    {
        $kelas = Kelas::create([
            'nama' => '3-C KMI',
            'wali_kelas_id' => $this->guru->id,
        ]);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('openEditModal', $kelas->id)
            ->assertSet('showFormModal', true)
            ->assertSet('isEdit', true)
            ->assertSet('editingId', $kelas->id)
            ->assertSet('nama', '3-C KMI')
            ->assertSet('wali_kelas_id', $this->guru->id);
    }

    public function test_kelas_form_validation_required_nama(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('openCreateModal')
            ->set('nama', '')
            ->call('save')
            ->assertHasErrors(['nama' => 'required']);
    }

    public function test_kelas_form_validation_unique_nama(): void
    {
        Kelas::create(['nama' => '1-A KMI']);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('openCreateModal')
            ->set('nama', '1-A KMI')
            ->call('save')
            ->assertHasErrors(['nama' => 'unique']);
    }

    public function test_kelas_form_can_create_new_kelas(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('openCreateModal')
            ->set('nama', '4-D KMI')
            ->set('wali_kelas_id', $this->guru->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showFormModal', false);

        $this->assertDatabaseHas('kelas', [
            'nama' => '4-D KMI',
            'wali_kelas_id' => $this->guru->id,
        ]);
    }

    public function test_kelas_form_can_update_existing_kelas(): void
    {
        $kelas = Kelas::create(['nama' => '5-E KMI']);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('openEditModal', $kelas->id)
            ->set('nama', '5-E KMI (Revisi)')
            ->set('wali_kelas_id', $this->guru->id)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showFormModal', false);

        $this->assertDatabaseHas('kelas', [
            'id' => $kelas->id,
            'nama' => '5-E KMI (Revisi)',
            'wali_kelas_id' => $this->guru->id,
        ]);
    }

    public function test_kelas_table_can_delete_empty_kelas(): void
    {
        $kelas = Kelas::create(['nama' => 'Kelas Kosong']);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('delete', $kelas->id);

        $this->assertDatabaseMissing('kelas', [
            'id' => $kelas->id,
        ]);
    }

    public function test_kelas_table_cannot_delete_kelas_with_active_santris(): void
    {
        $kelas = Kelas::create(['nama' => 'Kelas Berisi']);

        Santri::create([
            'nis' => '2026555',
            'nama' => 'Santri Aktif',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2010-05-05',
            'alamat' => 'Solo',
            'kelas_id' => $kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        $this->actingAs($this->admin);

        Livewire::test(KelasTable::class)
            ->call('delete', $kelas->id);

        // Kelas harus TETAP ADA di database
        $this->assertDatabaseHas('kelas', [
            'id' => $kelas->id,
        ]);
    }
}
