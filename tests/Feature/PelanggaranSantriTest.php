<?php

namespace Tests\Feature;

use App\Livewire\Pelanggaran\Santri\PelanggaranSantriDetail;
use App\Livewire\Pelanggaran\Santri\PelanggaranSantriForm;
use App\Livewire\Pelanggaran\Santri\PelanggaranSantriTable;
use App\Models\Kelas;
use App\Models\PelanggaranSantri;
use App\Models\Santri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PelanggaranSantriTest extends TestCase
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
            'nis' => '2026111',
            'nama' => 'Santri Pelanggar Test',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Jakarta',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);
    }

    public function test_guest_cannot_access_pelanggaran_santri_routes(): void
    {
        $this->get(route('pelanggaran-santri.index'))->assertRedirect(route('login'));
        $this->get(route('pelanggaran-santri.create'))->assertRedirect(route('login'));
    }

    public function test_pelanggaran_santri_table_can_render_data(): void
    {
        PelanggaranSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-20',
            'pelanggaran' => 'Terlambat Berjamaah',
            'keterangan' => 'Terlambat 15 menit',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriTable::class)
            ->assertSee('Santri Pelanggar Test')
            ->assertSee('Terlambat Berjamaah');
    }

    public function test_pelanggaran_santri_table_filter_search(): void
    {
        PelanggaranSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-20',
            'pelanggaran' => 'Bawa HP Tanpa Izin',
            'keterangan' => 'HP disita',
        ]);

        $santriLain = Santri::create([
            'nis' => '2026222',
            'nama' => 'Santri Lain',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2010-02-02',
            'alamat' => 'Bandung',
            'kelas_id' => $this->kelas->id,
            'kelas_umum' => '7',
            'satuan_pendidikan' => 'SPM Wustho',
        ]);

        PelanggaranSantri::create([
            'santri_id' => $santriLain->id,
            'tanggal' => '2026-08-21',
            'pelanggaran' => 'Keluar Tanpa Izin',
            'keterangan' => 'Kabur saat maghrib',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriTable::class)
            ->set('search', 'Bawa HP')
            ->assertSee('Bawa HP Tanpa Izin')
            ->assertDontSee('Keluar Tanpa Izin');
    }

    public function test_pelanggaran_santri_table_reset_filters(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriTable::class)
            ->set('search', 'Bawa HP')
            ->set('kelasKmi', (string) $this->kelas->id)
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('kelasKmi', '');
    }

    public function test_pelanggaran_santri_form_validation_required_fields(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriForm::class)
            ->set('form.tanggal', '')
            ->call('save')
            ->assertHasErrors([
                'form.santri_id' => 'required',
                'form.tanggal' => 'required',
                'form.pelanggaran' => 'required',
            ]);
    }

    public function test_pelanggaran_santri_form_validation_invalid_santri(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriForm::class)
            ->set('form.santri_id', 99999)
            ->set('form.tanggal', '2026-08-20')
            ->set('form.pelanggaran', 'Pelanggaran Test')
            ->call('save')
            ->assertHasErrors(['form.santri_id' => 'exists']);
    }

    public function test_pelanggaran_santri_form_can_create_new_record_with_document(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->image('bukti_pelanggaran.jpg', 600, 600);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriForm::class)
            ->set('form.santri_id', $this->santri->id)
            ->set('form.tanggal', '2026-08-25')
            ->set('form.pelanggaran', 'Merokok di Belakang Asrama')
            ->set('form.keterangan', 'Diberi SP1')
            ->set('dokumenUpload', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('pelanggaran-santri.index'));

        $record = PelanggaranSantri::where('pelanggaran', 'Merokok di Belakang Asrama')->first();
        $this->assertNotNull($record);
        $this->assertNotNull($record->dokumen_file);
        Storage::disk('local')->assertExists($record->dokumen_file);
    }

    public function test_pelanggaran_santri_form_can_update_existing_record(): void
    {
        $pelanggaran = PelanggaranSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-10',
            'pelanggaran' => 'Pelanggaran Lama',
            'keterangan' => 'Keterangan Lama',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriForm::class, ['id' => $pelanggaran->id])
            ->set('form.pelanggaran', 'Pelanggaran Terupdate')
            ->set('form.keterangan', 'Keterangan Baru')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('pelanggaran-santri.index'));

        $this->assertDatabaseHas('pelanggaran_santri', [
            'id' => $pelanggaran->id,
            'pelanggaran' => 'Pelanggaran Terupdate',
            'keterangan' => 'Keterangan Baru',
        ]);
    }

    public function test_pelanggaran_santri_table_can_delete_record_and_file(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->image('bukti.jpg', 300, 300);
        $path = $file->store('pelanggaran-santri', 'local');

        $pelanggaran = PelanggaranSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-12',
            'pelanggaran' => 'Pelanggaran Dihapus',
            'dokumen_file' => $path,
        ]);

        Storage::disk('local')->assertExists($path);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriTable::class)
            ->call('delete', $pelanggaran->id);

        $this->assertDatabaseMissing('pelanggaran_santri', [
            'id' => $pelanggaran->id,
        ]);

        Storage::disk('local')->assertMissing($path);
    }

    public function test_pelanggaran_santri_detail_can_be_rendered(): void
    {
        $pelanggaran = PelanggaranSantri::create([
            'santri_id' => $this->santri->id,
            'tanggal' => '2026-08-15',
            'pelanggaran' => 'Detail Pelanggaran Test',
            'keterangan' => 'Catatan Khusus',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriDetail::class, ['id' => $pelanggaran->id])
            ->assertSee('Detail Pelanggaran Test')
            ->assertSee('Santri Pelanggar Test');
    }

    public function test_pelanggaran_santri_detail_aborts_404_for_invalid_id(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranSantriDetail::class, ['id' => 99999])
            ->assertStatus(404);
    }
}
