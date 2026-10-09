<?php

namespace App\Livewire\Santri;

use App\Livewire\Forms\SantriFormObject;
use App\Services\KelasService;
use App\Services\SantriService;
use Livewire\Component;
use Livewire\WithFileUploads;

class SantriForm extends Component
{
    use WithFileUploads;

    public SantriFormObject $form;

    private SantriService $santriService;

    private KelasService $kelasService;

    public bool $isEdit = false;

    public float $cropRatio = 3 / 4; // 1:1 ratio

    public int $maxFileSize = 2048; // 2MB

    public array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    public $fotoUpload;

    public ?string $fotoLama = null;

    public array $kelasKmiOptions = [];

    public array $kelasUmumOptions = [];

    public array $satuanOptions = [];

    public function boot(SantriService $santriService, KelasService $kelasService): void
    {
        $this->santriService = $santriService;
        $this->kelasService = $kelasService;
    }

    public function mount(?int $id = null): void
    {
        $this->isEdit = $id !== null;
        $this->kelasKmiOptions = $this->kelasService->listForSelect();
        $this->kelasUmumOptions = SantriService::kelasUmum();
        $this->satuanOptions = SantriService::satuanPendidikan();

        if ($id) {
            $santri = $this->santriService->find($id);
            if (! $santri) {
                abort(404);
            }

            $this->form->setSantri($santri);
            $this->fotoLama = $santri->foto;
        }
    }

    public function save(): void
    {
        $this->form->validate();

        $data = $this->form->prepareData();

        if ($this->isEdit) {
            $this->santriService->update($this->form->santriId, $data, $this->fotoUpload);
            session()->flash('success', 'Data santri berhasil diperbarui.');
        } else {
            $this->santriService->create($data, $this->fotoUpload);
            session()->flash('success', 'Santri baru berhasil ditambahkan.');
        }

        $this->redirectRoute('santri.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.santri.santri-form');
    }
}
