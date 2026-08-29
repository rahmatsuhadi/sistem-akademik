<?php

namespace App\Livewire\Guru;

use App\Livewire\Forms\GuruFormObject;
use App\Services\GuruService;
use Livewire\Component;
use Livewire\WithFileUploads;

class GuruForm extends Component
{
    use WithFileUploads;

    public GuruFormObject $form;

    private GuruService $guruService;

    public bool $isEdit = false;

    public float $cropRatio = 3 / 4; // 1:1 default ratio

    // Konfigurasi file upload
    public int $maxFileSize = 2048; // dalam kilobyte (2MB)

    public array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    public $fotoUpload; // untuk menampung file upload baru

    public ?string $fotoLama = null; // untuk menampilkan foto existing

    public array $statusKepegawaianOptions = [];

    public array $statusPernikahanOptions = [];

    public array $bagianOptions = [];

    public function boot(GuruService $service): void
    {
        $this->guruService = $service;
    }

    public function mount(?int $id = null): void
    {
        $this->isEdit = $id !== null;
        $this->statusKepegawaianOptions = GuruService::statusKepegawaian();
        $this->statusPernikahanOptions = GuruService::statusPernikahan();
        $this->bagianOptions = GuruService::bagian();

        if ($id) {
            $guru = $this->guruService->find($id);
            if (! $guru) {
                abort(404);
            }
            $this->form->setGuru($guru);
            $this->fotoLama = $guru->foto;
        }
    }

    public function save(): void
    {
        $this->form->validate();

        $data = $this->form->prepareData();

        if ($this->isEdit) {
            $this->guruService->update($this->form->guruId, $data, $this->fotoUpload);
            session()->flash('success', 'Data guru berhasil diperbarui.');
        } else {
            $this->guruService->create($data, $this->fotoUpload);
            session()->flash('success', 'Guru baru berhasil ditambahkan.');
        }

        $this->redirectRoute('guru.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.guru.guru-form');
    }
}
