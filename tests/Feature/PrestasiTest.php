<?php

namespace Tests\Feature;

use App\Livewire\Prestasi\PrestasiDetail;
use App\Livewire\Prestasi\PrestasiForm;
use App\Livewire\Prestasi\PrestasiTable;
use App\Models\Kelas;
use App\Models\PrestasiSantri;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PrestasiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Kelas $kelas;

    protected Santri $santri;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
        $this->kelas = Kelas::create(['nama' => '1']);
        $this->santri = Santri::create([
            'nis' => '2026333',
            'nama' => 'Santri Berprestasi Test',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2010-03-03',
            'alamat' => 'Surabaya',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);
    }

    public function test_guest_cannot_access_prestasi_routes(): void
    {
        $this->get(route('prestasi.index'))->assertRedirect(route('login'));
        $this->get(route('prestasi.create'))->assertRedirect(route('login'));
    }

    public function test_prestasi_table_can_render_data(): void
    {
        PrestasiSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-10',
            'prestasi' => 'Juara 1 Lomba MHQ Nasional',
            'keterangan' => 'Kategori 10 Juz',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PrestasiTable::class)
            ->assertSee('Santri Berprestasi Test')
            ->assertSee('Juara 1 Lomba MHQ Nasional');
    }

    public function test_prestasi_table_filter_search(): void
    {
        PrestasiSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-10',
            'prestasi' => 'Juara 1 Pidato Bahasa Arab',
            'keterangan' => 'Tingkat Kabupaten',
        ]);

        $santriLain = Santri::create([
            'nis' => '2026444',
            'nama' => 'Santri Lain',
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '2010-04-04',
            'alamat' => 'Semarang',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        PrestasiSantri::create([
            'santri_id' => $santriLain->id,
            'tanggal' => '2026-08-11',
            'prestasi' => 'Juara 2 Kaligrafi',
            'keterangan' => 'Tingkat Provinsi',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PrestasiTable::class)
            ->set('search', 'Pidato')
            ->assertSee('Juara 1 Pidato Bahasa Arab')
            ->assertDontSee('Juara 2 Kaligrafi');
    }

    public function test_prestasi_table_reset_filters(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PrestasiTable::class)
            ->set('search', 'MHQ')
            ->set('kelasKmi', (string) $this->kelas->id)
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('kelasKmi', '');
    }

    public function test_prestasi_form_validation_required_fields(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PrestasiForm::class)
            ->set('form.tanggal', '')
            ->call('save')
            ->assertHasErrors([
                'form.santri_id' => 'required',
                'form.tanggal' => 'required',
                'form.prestasi' => 'required',
            ]);
    }

    public function test_prestasi_form_validation_invalid_santri(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PrestasiForm::class)
            ->set('form.santri_id', 99999)
            ->set('form.tanggal', '2026-08-20')
            ->set('form.prestasi', 'Prestasi Test')
            ->call('save')
            ->assertHasErrors(['form.santri_id' => 'exists']);
    }

    public function test_prestasi_form_can_create_new_record_with_document(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->create('sertifikat.pdf', 1024, 'application/pdf');

        $this->actingAs($this->user);

        Livewire::test(PrestasiForm::class)
            ->set('form.santri_id', $this->santri->id)
            ->set('form.tanggal', '2026-08-22')
            ->set('form.prestasi', 'Juara Umum Olimpiade Sains')
            ->set('form.keterangan', 'Mendapatkan Piala Bergilir')
            ->set('dokumenUpload', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('prestasi.index'));

        $record = PrestasiSantri::where('prestasi', 'Juara Umum Olimpiade Sains')->first();
        $this->assertNotNull($record);
        $this->assertNotNull($record->dokumen_file);
        Storage::disk('local')->assertExists($record->dokumen_file);
    }

    public function test_prestasi_form_can_update_existing_record(): void
    {
        $prestasi = PrestasiSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-01',
            'prestasi' => 'Prestasi Lama',
            'keterangan' => 'Keterangan Lama',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PrestasiForm::class, ['id' => $prestasi->id])
            ->set('form.prestasi', 'Prestasi Terupdate')
            ->set('form.keterangan', 'Keterangan Baru')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('prestasi.index'));

        $this->assertDatabaseHas('prestasi_santri', [
            'id' => $prestasi->id,
            'prestasi' => 'Prestasi Terupdate',
            'keterangan' => 'Keterangan Baru',
        ]);
    }

    public function test_prestasi_table_can_delete_record_and_file(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->create('sertifikat_hapus.pdf', 500, 'application/pdf');
        $path = $file->store('prestasi', 'local');

        $prestasi = PrestasiSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-05',
            'prestasi' => 'Prestasi Hapus',
            'dokumen_file' => $path,
        ]);

        Storage::disk('local')->assertExists($path);

        $this->actingAs($this->user);

        Livewire::test(PrestasiTable::class)
            ->call('delete', $prestasi->id);

        $this->assertDatabaseMissing('prestasi_santri', [
            'id' => $prestasi->id,
        ]);

        Storage::disk('local')->assertMissing($path);
    }

    public function test_prestasi_detail_can_be_rendered(): void
    {
        $prestasi = PrestasiSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-18',
            'prestasi' => 'Detail Prestasi Test',
            'keterangan' => 'Sertifikat Terlampir',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PrestasiDetail::class, ['id' => $prestasi->id])
            ->assertSee('Detail Prestasi Test')
            ->assertSee('Santri Berprestasi Test');
    }

    public function test_prestasi_detail_aborts_404_for_invalid_id(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PrestasiDetail::class, ['id' => 99999])
            ->assertStatus(404);
    }
}
