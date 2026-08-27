<?php

namespace App\Livewire\Pelanggaran\Santri;

use App\Livewire\Forms\PelanggaranSantriFormObject;
use App\Models\Santri;
use App\Services\PelanggaranSantriService;
use Livewire\Component;
use Livewire\WithFileUploads;

class PelanggaranSantriForm extends Component
{
    use WithFileUploads;

    public PelanggaranSantriFormObject $form;

    private PelanggaranSantriService $pelanggaranSantriService;

    public bool $isEdit = false;

    public int $maxFileSize = 5120; // 5MB

    public array $allowedExtensions = ['jpg', 'jpeg', 'png'];

    public $dokumenUpload;

    public ?string $dokumenLama = null;

    public ?int $redirectSantriId = null;

    public function boot(PelanggaranSantriService $service): void
    {
        $this->pelanggaranSantriService = $service;
    }

    public function mount(?int $id = null): void
    {
        $this->isEdit = $id !== null;

        $santriIdParam = request()->query('santri_id');
        if ($santriIdParam && Santri::where('id', $santriIdParam)->exists()) {
            $this->redirectSantriId = (int) $santriIdParam;
        }

        if ($id) {
            $pelanggaran = $this->pelanggaranSantriService->find($id);
            if (! $pelanggaran) {
                abort(404);
            }

            $this->form->setPelanggaran($pelanggaran);
            $this->dokumenLama = $pelanggaran->dokumen_file;
        } else {
            $this->form->tanggal = date('Y-m-d');
            if ($this->redirectSantriId) {
                $this->form->santri_id = (string) $this->redirectSantriId;
            }
        }
    }

    public function removeDokumenUpload(): void
    {
        $this->dokumenUpload = null;
    }

    public function save(): void
    {
        $this->form->validate();

        $data = $this->form->prepareData();

        if ($this->isEdit) {
            $this->pelanggaranSantriService->update($this->form->pelanggaranId, $data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran santri berhasil diperbarui.');
        } else {
            $this->pelanggaranSantriService->create($data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran santri baru berhasil dicatat.');
        }

        if ($this->redirectSantriId) {
            $this->redirectRoute('santri.show', ['id' => (int) $data['santri_id']], navigate: true);
        } else {
            $this->redirectRoute('pelanggaran-santri.index', navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.pelanggaran.santri.pelanggaran-santri-form');
    }
}
