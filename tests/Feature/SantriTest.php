<?php

namespace Tests\Feature;

use App\Livewire\Santri\SantriForm;
use App\Livewire\Santri\SantriTable;
use App\Models\Kelas;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SantriTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
        $this->kelas = Kelas::create(['nama' => '1']);
    }

    public function test_santri_table_can_render_data_from_database(): void
    {
        Santri::create([
            'nis' => '2026999',
            'nama' => 'Santri Testing DB',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-05-20',
            'alamat' => 'Jl. Test No 123',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        $this->actingAs($this->user);

        Livewire::test(SantriTable::class)
            ->assertSee('Santri Testing DB')
            ->assertSee('NIS: 2026999');
    }

    public function test_santri_table_filter_search(): void
    {
        Santri::create([
            'nis' => '2026001',
            'nama' => 'Budi Santoso',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2009-01-01',
            'alamat' => 'Bandung',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '8',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        Santri::create([
            'nis' => '2026002',
            'nama' => 'Siti Rahma',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2009-02-02',
            'alamat' => 'Surabaya',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '9',
            'satuan_pendidikan' => 'PKBM Armada',
        ]);

        $this->actingAs($this->user);

        Livewire::test(SantriTable::class)
            ->set('search', 'Budi')
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Rahma');
    }

    public function test_santri_form_can_create_new_santri_with_photo(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('santri_photo.jpg', 400, 400);

        $this->actingAs($this->user);

        Livewire::test(SantriForm::class)
            ->set('form.nis', '2026888')
            ->set('form.nama', 'Santri Upload')
            ->set('form.tempat_lahir', 'Bogor')
            ->set('form.tanggal_lahir', '2011-03-15')
            ->set('form.alamat', 'Jl. Pajajaran No 5')
            ->set('form.kelas_id', $this->kelas->id)
            ->set('form.kelas_umum', '7')
            ->set('form.satuan_pendidikan', 'SPM Wustho')
            ->set('fotoUpload', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('santri.index'));

        $santri = Santri::where('nis', '2026888')->first();
        $this->assertNotNull($santri);
        $this->assertNotNull($santri->foto);
        Storage::disk('public')->assertExists($santri->foto);
    }

    public function test_santri_form_can_update_existing_santri(): void
    {
        $santri = Santri::create([
            'nis' => '2026777',
            'nama' => 'Santri Lama',
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '2010-10-10',
            'alamat' => 'Jl. Pemuda',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        $this->actingAs($this->user);

        Livewire::test(SantriForm::class, ['id' => $santri->id])
            ->set('form.nama', 'Santri Terupdate')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('santri.index'));

        $this->assertDatabaseHas('santri', [
            'id' => $santri->id,
            'nama' => 'Santri Terupdate',
        ]);
    }

    public function test_santri_table_can_delete_santri(): void
    {
        $santri = Santri::create([
            'nis' => '2026666',
            'nama' => 'Santri Hapus',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2010-10-10',
            'alamat' => 'Solo',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        $this->actingAs($this->user);

        Livewire::test(SantriTable::class)
            ->call('delete', $santri->id);

        $this->assertSoftDeleted('santri', [
            'id' => $santri->id,
        ]);
    }

    public function test_santri_detail_displays_riwayat_kelas_timeline(): void
    {
        $santri = Santri::create([
            'nis' => '2026777',
            'nama' => 'Santri Riwayat',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2010-10-10',
            'alamat' => 'Solo',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        $ta = \App\Models\TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        \App\Models\AnggotaKelas::create([
            'santri_id' => $santri->id,
            'kelas_id' => $this->kelas->id,
            'tahun_ajaran_id' => $ta->id,
            'status' => 'aktif',
            'tanggal_mulai' => '2026-07-15',
        ]);

        $this->actingAs($this->user);

        $response = $this->get(route('santri.show', $santri->id));
        $response->assertOk();
        $response->assertSee('Linimasa Riwayat Penempatan');
        $response->assertSee($this->kelas->nama);
    }


    public function test_creating_santri_with_class_creates_initial_anggota_kelas(): void
    {
        $ta = \App\Models\TahunAjaran::create([
            'tahun' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $this->actingAs($this->user);

        $service = app(\App\Services\SantriService::class);
        $santri = $service->create([
            'nis' => '2026888',
            'nama' => 'Santri Penempatan Awal',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '2010-10-10',
            'alamat' => 'Solo',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        $this->assertDatabaseHas('anggota_kelases', [
            'santri_id' => $santri->id,
            'kelas_id' => $this->kelas->id,
            'tahun_ajaran_id' => $ta->id,
            'status' => 'aktif',
        ]);
    }

}
