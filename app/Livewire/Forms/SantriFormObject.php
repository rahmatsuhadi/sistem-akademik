<?php

namespace App\Livewire\Forms;

use App\Models\Santri;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Form;

class SantriFormObject extends Form
{
    public ?int $santriId = null;

    public ?string $nis = '';

    public string $nama = '';

    public string $tempat_lahir = '';

    public string $tanggal_lahir = '';

    public string $alamat = '';

    public ?string $nama_orang_tua = '';

    public ?string $nomor_telepon = '';

    public string $kelas_id = '';

    public string $kelas_umum = '';

    public string $satuan_pendidikan = '';

    public function setSantri(Santri $santri): void
    {
        $this->santriId = $santri->id;
        $this->nis = $santri->nis;
        $this->nama = $santri->nama ?? '';
        $this->tempat_lahir = $santri->tempat_lahir ?? '';
        $this->tanggal_lahir = $santri->tanggal_lahir ? Carbon::parse($santri->tanggal_lahir)->format('Y-m-d') : '';
        $this->alamat = $santri->alamat ?? '';
        $this->nama_orang_tua = $santri->nama_orang_tua ?? '';
        $this->nomor_telepon = $santri->nomor_telepon ?? '';
        $this->kelas_id = (string) ($santri->kelas_id ?? '');
        $this->kelas_umum = (string) ($santri->kelas_umum ?? '');
        $this->satuan_pendidikan = (string) ($santri->satuan_pendidikan ?? '');
    }

    public function rules(): array
    {
        return [
            'nis' => ['nullable', 'string', 'max:50', Rule::unique('santri', 'nis')->ignore($this->santriId)],
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'nama_orang_tua' => ['nullable', 'string', 'max:255'],
            'nomor_telepon' => ['nullable', 'string', 'max:50'],
            'kelas_id' => [$this->santriId ? 'nullable' : 'required', 'exists:kelas,id'],
            'kelas_umum' => ['required', 'in:7,8,9,10,11,12,Kuliah'],
            'satuan_pendidikan' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nis.unique' => 'NIS sudah terdaftar.',
            'nis.max' => 'NIS maksimal 50 karakter.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 255 karakter.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'alamat.required' => 'Alamat wajib diisi.',
            'kelas_id.required' => 'Kelas KMI wajib dipilih untuk santri baru.',
            'kelas_id.exists' => 'Pilihan kelas KMI tidak valid.',
            'kelas_umum.required' => 'Kelas umum wajib dipilih.',
            'kelas_umum.in' => 'Pilihan kelas umum tidak valid.',
            'satuan_pendidikan.required' => 'Satuan pendidikan wajib dipilih.',
        ];
    }

    public function prepareData(): array
    {
        $data = $this->all();
        if (array_key_exists('nis', $data) && trim((string) $data['nis']) === '') {
            $data['nis'] = null;
        }
        if ($this->santriId) {
            unset($data['kelas_id']);
        }
        unset($data['santriId']);

        return $data;
    }
}
