<?php

namespace App\Livewire\Forms;

use App\Models\PelanggaranGuru;
use Illuminate\Support\Carbon;
use Livewire\Form;

class PelanggaranGuruFormObject extends Form
{
    public ?int $pelanggaranId = null;

    public string $guru_id = '';

    public string $tanggal = '';

    public string $pelanggaran = '';

    public string $keterangan = '';

    public function setPelanggaran(PelanggaranGuru $pelanggaran): void
    {
        $this->pelanggaranId = $pelanggaran->id;
        $this->guru_id = (string) ($pelanggaran->guru_id ?? '');
        $this->tanggal = $pelanggaran->tanggal ? Carbon::parse($pelanggaran->tanggal)->format('Y-m-d') : date('Y-m-d');
        $this->pelanggaran = $pelanggaran->pelanggaran ?? '';
        $this->keterangan = $pelanggaran->keterangan ?? '';
    }

    public function rules(): array
    {
        return [
            'guru_id' => ['required', 'exists:guru,id'],
            'tanggal' => ['required', 'date'],
            'pelanggaran' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'guru_id.required' => 'Guru/Ustadz wajib dipilih.',
            'guru_id.exists' => 'Guru yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal pelanggaran wajib diisi.',
            'pelanggaran.required' => 'Nama/jenis pelanggaran wajib diisi.',
        ];
    }

    public function prepareData(): array
    {
        $data = $this->all();
        unset($data['pelanggaranId']);

        return $data;
    }
}
