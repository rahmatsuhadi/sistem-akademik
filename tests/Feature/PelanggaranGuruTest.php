<?php

namespace Tests\Feature;

use App\Livewire\Pelanggaran\Guru\PelanggaranGuruDetail;
use App\Livewire\Pelanggaran\Guru\PelanggaranGuruForm;
use App\Livewire\Pelanggaran\Guru\PelanggaranGuruTable;
use App\Models\Guru;
use App\Models\PelanggaranGuru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PelanggaranGuruTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected Guru $guru;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
        $this->guru = Guru::create([
            'nip' => '19900101202001',
            'nama' => 'Ustadz Ahmad Fauzi',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '08123456789',
            'pendidikan' => 'S1 Pendidikan',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengajaran',
        ]);
    }

    public function test_guest_cannot_access_pelanggaran_guru_routes(): void
    {
        $this->get(route('pelanggaran-guru.index'))->assertRedirect(route('login'));
        $this->get(route('pelanggaran-guru.create'))->assertRedirect(route('login'));
    }

    public function test_pelanggaran_guru_table_can_render_data(): void
    {
        PelanggaranGuru::create([
            'guru_id' => $this->guru->id,
            'tanggal' => '2026-08-15',
            'pelanggaran' => 'Terlambat Masuk Kelas',
            'keterangan' => 'Terlambat 20 menit di Jam ke-1',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruTable::class)
            ->assertSee('Ustadz Ahmad Fauzi')
            ->assertSee('Terlambat Masuk Kelas');
    }

    public function test_pelanggaran_guru_table_filter_search(): void
    {
        PelanggaranGuru::create([
            'guru_id' => $this->guru->id,
            'tanggal' => '2026-08-15',
            'pelanggaran' => 'Tidak Mengisi Jurnal Mengajar',
            'keterangan' => 'Lupa rekap absen',
        ]);

        $guruLain = Guru::create([
            'nip' => '19920202202002',
            'nama' => 'Ustadz Budi Santoso',
            'tempat_lahir' => 'Jogja',
            'tanggal_lahir' => '1992-02-02',
            'alamat' => 'Jogja',
            'kontak' => '08987654321',
            'pendidikan' => 'S1 Pendidikan',
            'status_kepegawaian' => 'Kontrak',
            'status_pernikahan' => 'Lajang',
            'bagian' => 'Pengasuhan',
        ]);

        PelanggaranGuru::create([
            'guru_id' => $guruLain->id,
            'tanggal' => '2026-08-16',
            'pelanggaran' => 'Absen Piket Malam',
            'keterangan' => 'Tanpa keterangan',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruTable::class)
            ->set('search', 'Jurnal')
            ->assertSee('Tidak Mengisi Jurnal Mengajar')
            ->assertDontSee('Absen Piket Malam');
    }

    public function test_pelanggaran_guru_table_reset_filters(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruTable::class)
            ->set('search', 'Terlambat')
            ->set('bagian', 'Pengajaran')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('bagian', '');
    }

    public function test_pelanggaran_guru_form_validation_required_fields(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruForm::class)
            ->set('form.tanggal', '')
            ->call('save')
            ->assertHasErrors([
                'form.guru_id' => 'required',
                'form.tanggal' => 'required',
                'form.pelanggaran' => 'required',
            ]);
    }

    public function test_pelanggaran_guru_form_validation_invalid_guru(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruForm::class)
            ->set('form.guru_id', 99999)
            ->set('form.tanggal', '2026-08-20')
            ->set('form.pelanggaran', 'Pelanggaran Test')
            ->call('save')
            ->assertHasErrors(['form.guru_id' => 'exists']);
    }

    public function test_pelanggaran_guru_form_can_create_new_record_with_document(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->image('lampiran_pelanggaran.png', 500, 500);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruForm::class)
            ->set('form.guru_id', $this->guru->id)
            ->set('form.tanggal', '2026-08-22')
            ->set('form.pelanggaran', 'Absen Rapat Evaluasi')
            ->set('form.keterangan', 'Tanpa konfirmasi sekretaris')
            ->set('dokumenUpload', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('pelanggaran-guru.index'));

        $record = PelanggaranGuru::where('pelanggaran', 'Absen Rapat Evaluasi')->first();
        $this->assertNotNull($record);
        $this->assertNotNull($record->dokumen_file);
        Storage::disk('local')->assertExists($record->dokumen_file);
    }

    public function test_pelanggaran_guru_form_can_update_existing_record(): void
    {
        $pelanggaran = PelanggaranGuru::create([
            'guru_id' => $this->guru->id,
            'tanggal' => '2026-08-01',
            'pelanggaran' => 'Pelanggaran Dulu',
            'keterangan' => 'Keterangan Dulu',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruForm::class, ['id' => $pelanggaran->id])
            ->set('form.pelanggaran', 'Pelanggaran Guru Terupdate')
            ->set('form.keterangan', 'Keterangan Revisi')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('pelanggaran-guru.index'));

        $this->assertDatabaseHas('pelanggaran_guru', [
            'id' => $pelanggaran->id,
            'pelanggaran' => 'Pelanggaran Guru Terupdate',
            'keterangan' => 'Keterangan Revisi',
        ]);
    }

    public function test_pelanggaran_guru_table_can_delete_record_and_file(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->image('bukti_guru.jpg', 300, 300);
        $path = $file->store('pelanggaran-guru', 'local');

        $pelanggaran = PelanggaranGuru::create([
            'guru_id' => $this->guru->id,
            'tanggal' => '2026-08-05',
            'pelanggaran' => 'Pelanggaran Hapus',
            'dokumen_file' => $path,
        ]);

        Storage::disk('local')->assertExists($path);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruTable::class)
            ->call('delete', $pelanggaran->id);

        $this->assertDatabaseMissing('pelanggaran_guru', [
            'id' => $pelanggaran->id,
        ]);

        Storage::disk('local')->assertMissing($path);
    }

    public function test_pelanggaran_guru_detail_can_be_rendered(): void
    {
        $pelanggaran = PelanggaranGuru::create([
            'guru_id' => $this->guru->id,
            'tanggal' => '2026-08-18',
            'pelanggaran' => 'Detail Pelanggaran Guru Test',
            'keterangan' => 'Catatan Tambahan',
        ]);

        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruDetail::class, ['id' => $pelanggaran->id])
            ->assertSee('Detail Pelanggaran Guru Test')
            ->assertSee('Ustadz Ahmad Fauzi');
    }

    public function test_pelanggaran_guru_detail_aborts_404_for_invalid_id(): void
    {
        $this->actingAs($this->user);

        Livewire::test(PelanggaranGuruDetail::class, ['id' => 99999])
            ->assertStatus(404);
    }
}
