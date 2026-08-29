<?php

namespace App\Livewire\Forms;

use App\Models\PelanggaranSantri;
use Illuminate\Support\Carbon;
use Livewire\Form;

class PelanggaranSantriFormObject extends Form
{
    public ?int $pelanggaranId = null;

    public string $santri_id = '';

    public string $tanggal = '';

    public string $pelanggaran = '';

    public string $keterangan = '';

    public function setPelanggaran(PelanggaranSantri $pelanggaran): void
    {
        $this->pelanggaranId = $pelanggaran->id;
        $this->santri_id = (string) ($pelanggaran->santri_id ?? '');
        $this->tanggal = $pelanggaran->tanggal ? Carbon::parse($pelanggaran->tanggal)->format('Y-m-d') : date('Y-m-d');
        $this->pelanggaran = $pelanggaran->pelanggaran ?? '';
        $this->keterangan = $pelanggaran->keterangan ?? '';
    }

    public function rules(): array
    {
        return [
            'santri_id' => ['required', 'exists:santri,id'],
            'tanggal' => ['required', 'date'],
            'pelanggaran' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'santri_id.required' => 'Santri wajib dipilih.',
            'santri_id.exists' => 'Santri yang dipilih tidak valid.',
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
