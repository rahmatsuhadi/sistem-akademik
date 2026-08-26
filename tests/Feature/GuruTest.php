<?php

namespace Tests\Feature;

use App\Livewire\Guru\GuruForm;
use App\Livewire\Guru\GuruTable;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GuruTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_guest_cannot_access_guru_routes(): void
    {
        $this->get(route('guru.index'))->assertRedirect(route('login'));
        $this->get(route('guru.create'))->assertRedirect(route('login'));
    }

    public function test_guru_table_can_render_data_from_database(): void
    {
        $userGuru = User::factory()->create([
            'email' => 'ahmad@siakad.id',
            'role' => User::ROLE_GURU,
        ]);

        Guru::create([
            'user_id' => $userGuru->id,
            'nip' => '19900101202001',
            'nama' => 'Ustadz Ahmad Fauzi',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '08123456789',
            'pendidikan' => 'S1 Pendidikan Islam',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'Pengajaran',
        ]);

        $this->actingAs($this->admin);

        Livewire::test(GuruTable::class)
            ->assertSee('Ustadz Ahmad Fauzi')
            ->assertSee('19900101202001');
    }

    public function test_guru_table_filter_search(): void
    {
        $guru1 = Guru::create([
            'nip' => '19900101202001',
            'nama' => 'Ustadz Ahmad',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '08123456789',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'KMI',
        ]);

        $guru2 = Guru::create([
            'nip' => '19920202202002',
            'nama' => 'Ustadz Budi',
            'tempat_lahir' => 'Jogja',
            'tanggal_lahir' => '1992-02-02',
            'alamat' => 'Jogja',
            'kontak' => '08987654321',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Kontrak',
            'status_pernikahan' => 'Lajang',
            'bagian' => 'Riayah',
        ]);

        $this->actingAs($this->admin);

        Livewire::test(GuruTable::class)
            ->set('search', 'Ahmad')
            ->assertSee('Ustadz Ahmad')
            ->assertDontSee('Ustadz Budi');
    }

    public function test_guru_table_filter_by_bagian(): void
    {
        Guru::create([
            'nip' => '19900101202001',
            'nama' => 'Ustadz KMI',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1990-01-01',
            'alamat' => 'Surakarta',
            'kontak' => '08123456789',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Tetap',
            'status_pernikahan' => 'Menikah',
            'bagian' => 'KMI',
        ]);

        Guru::create([
            'nip' => '19920202202002',
            'nama' => 'Ustadz Riayah',
            'tempat_lahir' => 'Jogja',
            'tanggal_lahir' => '1992-02-02',
            'alamat' => 'Jogja',
            'kontak' => '08987654321',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Kontrak',
            'status_pernikahan' => 'Lajang',
            'bagian' => 'Riayah',
        ]);

        $this->actingAs($this->admin);

        Livewire::test(GuruTable::class)
            ->set('bagian', 'KMI')
            ->assertSee('Ustadz KMI')
            ->assertDontSee('Ustadz Riayah');
    }

    public function test_guru_table_reset_filters(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(GuruTable::class)
            ->set('search', 'Ahmad')
            ->set('bagian', 'KMI')
            ->set('statusKepegawaian', 'Tetap')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('bagian', '')
            ->assertSet('statusKepegawaian', '');
    }

    public function test_guru_form_validation_required_fields(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(GuruForm::class)
            ->call('save')
            ->assertHasErrors([
                'form.nama' => 'required',
                'form.email' => 'required',
                'form.tempat_lahir' => 'required',
                'form.tanggal_lahir' => 'required',
                'form.alamat' => 'required',
                'form.kontak' => 'required',
                'form.pendidikan' => 'required',
                'form.status_kepegawaian' => 'required',
                'form.status_pernikahan' => 'required',
                'form.bagian' => 'required',
            ]);
    }

    public function test_guru_form_validation_unique_email(): void
    {
        User::factory()->create(['email' => 'guru.lama@siakad.id']);

        $this->actingAs($this->admin);

        Livewire::test(GuruForm::class)
            ->set('form.email', 'guru.lama@siakad.id')
            ->call('save')
            ->assertHasErrors(['form.email' => 'unique']);
    }

    public function test_guru_form_can_create_new_guru_with_photo_and_user_account(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('guru_photo.jpg', 300, 400);

        $this->actingAs($this->admin);

        Livewire::test(GuruForm::class)
            ->set('form.nip', '19950505202101')
            ->set('form.nama', 'Ustadz Baru')
            ->set('form.email', 'ustadz.baru@siakad.id')
            ->set('form.tempat_lahir', 'Semarang')
            ->set('form.tanggal_lahir', '1995-05-05')
            ->set('form.alamat', 'Jl. Pandanaran No 10')
            ->set('form.kontak', '081399887766')
            ->set('form.pendidikan', 'S2 Magister Agama')
            ->set('form.status_kepegawaian', 'Tetap')
            ->set('form.status_pernikahan', 'Menikah')
            ->set('form.bagian', 'KMI')
            ->set('fotoUpload', $file)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('guru.index'));

        $user = User::where('email', 'ustadz.baru@siakad.id')->first();
        $this->assertNotNull($user);
        $this->assertEquals(User::ROLE_GURU, $user->role);

        $guru = Guru::where('nip', '19950505202101')->first();
        $this->assertNotNull($guru);
        $this->assertEquals($user->id, $guru->user_id);
        $this->assertNotNull($guru->foto);
        Storage::disk('public')->assertExists($guru->foto);
    }

    public function test_guru_form_can_update_existing_guru(): void
    {
        $userGuru = User::factory()->create([
            'email' => 'ustadz.lama@siakad.id',
            'role' => User::ROLE_GURU,
        ]);

        $guru = Guru::create([
            'user_id' => $userGuru->id,
            'nip' => '19910101202001',
            'nama' => 'Ustadz Lama',
            'tempat_lahir' => 'Solo',
            'tanggal_lahir' => '1991-01-01',
            'alamat' => 'Solo',
            'kontak' => '081234567',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Pengabdian',
            'status_pernikahan' => 'Lajang',
            'bagian' => 'TU',
        ]);

        $this->actingAs($this->admin);

        Livewire::test(GuruForm::class, ['id' => $guru->id])
            ->set('form.nama', 'Ustadz Lama Updated')
            ->set('form.status_kepegawaian', 'Tetap')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('guru.index'));

        $this->assertDatabaseHas('guru', [
            'id' => $guru->id,
            'nama' => 'Ustadz Lama Updated',
            'status_kepegawaian' => 'Tetap',
        ]);
    }

    public function test_guru_table_can_delete_guru_and_cleanup_photo(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('guru_hapus.jpg', 200, 200);
        $path = $file->store('gurus', 'public');

        $guru = Guru::create([
            'nip' => '19990909202009',
            'nama' => 'Ustadz Hapus',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1999-09-09',
            'alamat' => 'Bandung',
            'kontak' => '0812345678',
            'pendidikan' => 'S1',
            'status_kepegawaian' => 'Kontrak',
            'status_pernikahan' => 'Lajang',
            'bagian' => 'IT',
            'foto' => $path,
        ]);

        Storage::disk('public')->assertExists($path);

        $this->actingAs($this->admin);

        Livewire::test(GuruTable::class)
            ->call('delete', $guru->id);

        $this->assertDatabaseMissing('guru', [
            'id' => $guru->id,
        ]);

        Storage::disk('public')->assertMissing($path);
    }
}
