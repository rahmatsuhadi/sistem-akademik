<?php

namespace App\Livewire\Forms;

use App\Models\Guru;
use Illuminate\Validation\Rule;
use Livewire\Form;

class GuruFormObject extends Form
{
    public ?int $guruId = null;

    public ?string $nip = '';

    public string $nama = '';

    public string $email = '';

    public string $tempat_lahir = '';

    public string $tanggal_lahir = '';

    public string $alamat = '';

    public string $kontak = '';

    public string $pendidikan = '';

    public string $status_kepegawaian = '';

    public string $status_pernikahan = '';

    public string $bagian = '';

    public function setGuru(Guru $guru): void
    {
        $this->guruId = $guru->id;
        $this->nip = $guru->nip;
        $this->nama = $guru->nama ?? '';
        $this->email = $guru->user?->email ?? '';
        $this->tempat_lahir = $guru->tempat_lahir ?? '';
        $this->tanggal_lahir = $guru->tanggal_lahir ? (is_string($guru->tanggal_lahir) ? $guru->tanggal_lahir : $guru->tanggal_lahir->format('Y-m-d')) : '';
        $this->alamat = $guru->alamat ?? '';
        $this->kontak = $guru->kontak ?? '';
        $this->pendidikan = $guru->pendidikan ?? '';
        $this->status_kepegawaian = $guru->status_kepegawaian ?? '';
        $this->status_pernikahan = $guru->status_pernikahan ?? '';
        $this->bagian = $guru->bagian ?? '';
    }

    public function rules(): array
    {
        $userId = null;
        if ($this->guruId) {
            $guru = Guru::find($this->guruId);
            $userId = $guru?->user_id;
        }

        return [
            'nip' => ['nullable', 'string', 'max:50', Rule::unique('guru', 'nip')->ignore($this->guruId)],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'kontak' => ['required', 'string', 'max:20'],
            'pendidikan' => ['required', 'string', 'max:255'],
            'status_kepegawaian' => ['required', 'in:Pengabdian,Kontrak,Tetap'],
            'status_pernikahan' => ['required', 'in:Lajang,Menikah,Duda,Janda'],
            'bagian' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nip.unique' => 'NIP sudah terdaftar pada guru lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar pada akun pengguna lain.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'kontak.required' => 'Nomor kontak/WA wajib diisi.',
            'pendidikan.required' => 'Pendidikan terakhir wajib diisi.',
            'status_kepegawaian.required' => 'Status kepegawaian wajib dipilih.',
            'status_pernikahan.required' => 'Status pernikahan wajib dipilih.',
            'bagian.required' => 'Bagian unit tugas wajib dipilih.',
        ];
    }

    public function prepareData(): array
    {
        $data = $this->all();
        if (array_key_exists('nip', $data) && trim((string) $data['nip']) === '') {
            $data['nip'] = null;
        }
        unset($data['guruId']);

        return $data;
    }
}
