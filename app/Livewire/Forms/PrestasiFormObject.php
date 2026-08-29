<?php

namespace App\Livewire\Forms;

use App\Models\PrestasiSantri;
use Illuminate\Support\Carbon;
use Livewire\Form;

class PrestasiFormObject extends Form
{
    public ?int $prestasiId = null;

    public string $santri_id = '';

    public string $tanggal = '';

    public string $prestasi = '';

    public string $keterangan = '';

    public function setPrestasi(PrestasiSantri $prestasi): void
    {
        $this->prestasiId = $prestasi->id;
        $this->santri_id = (string) ($prestasi->santri_id ?? '');
        $this->tanggal = $prestasi->tanggal ? Carbon::parse($prestasi->tanggal)->format('Y-m-d') : date('Y-m-d');
        $this->prestasi = $prestasi->prestasi ?? '';
        $this->keterangan = $prestasi->keterangan ?? '';
    }

    public function rules(): array
    {
        return [
            'santri_id' => ['required', 'exists:santri,id'],
            'tanggal' => ['required', 'date'],
            'prestasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'santri_id.required' => 'Santri wajib dipilih.',
            'santri_id.exists' => 'Santri yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal perolehan prestasi wajib diisi.',
            'prestasi.required' => 'Nama/kategori prestasi wajib diisi.',
        ];
    }

    public function prepareData(): array
    {
        $data = $this->all();
        unset($data['prestasiId']);

        return $data;
    }
}
