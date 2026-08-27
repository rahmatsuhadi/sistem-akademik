<?php

namespace App\Livewire\Prestasi;

use App\Livewire\Forms\PrestasiFormObject;
use App\Models\Santri;
use App\Services\PrestasiSantriService;
use Livewire\Component;
use Livewire\WithFileUploads;

class PrestasiForm extends Component
{
    use WithFileUploads;

    public PrestasiFormObject $form;

    private PrestasiSantriService $prestasiService;

    public bool $isEdit = false;

    public int $maxFileSize = 5120; // 5MB

    public array $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

    public $dokumenUpload;

    public ?string $dokumenLama = null;

    public ?int $redirectSantriId = null;

    public function boot(PrestasiSantriService $service): void
    {
        $this->prestasiService = $service;
    }

    public function mount(?int $id = null): void
    {
        $this->isEdit = $id !== null;

        $santriIdParam = request()->query('santri_id');
        if ($santriIdParam && Santri::where('id', $santriIdParam)->exists()) {
            $this->redirectSantriId = (int) $santriIdParam;
        }

        if ($id) {
            $prestasi = $this->prestasiService->find($id);
            if (! $prestasi) {
                abort(404);
            }

            $this->form->setPrestasi($prestasi);
            $this->dokumenLama = $prestasi->dokumen_file;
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
            $this->prestasiService->update($this->form->prestasiId, $data, $this->dokumenUpload);
            session()->flash('success', 'Data prestasi santri berhasil diperbarui.');
        } else {
            $this->prestasiService->create($data, $this->dokumenUpload);
            session()->flash('success', 'Prestasi santri baru berhasil dicatat.');
        }

        if ($this->redirectSantriId) {
            $this->redirectRoute('santri.show', ['id' => (int) $data['santri_id']], navigate: true);
        } else {
            $this->redirectRoute('prestasi.index', navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.prestasi.prestasi-form');
    }
}
