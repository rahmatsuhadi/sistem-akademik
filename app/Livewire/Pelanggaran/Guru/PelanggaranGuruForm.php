<?php

namespace App\Livewire\Pelanggaran\Guru;

use App\Livewire\Forms\PelanggaranGuruFormObject;
use App\Models\Guru;
use App\Services\PelanggaranGuruService;
use Livewire\Component;
use Livewire\WithFileUploads;

class PelanggaranGuruForm extends Component
{
    use WithFileUploads;

    public PelanggaranGuruFormObject $form;

    private PelanggaranGuruService $pelanggaranGuruService;

    public bool $isEdit = false;

    public int $maxFileSize = 5120; // 5MB

    public array $allowedExtensions = ['jpg', 'jpeg', 'png'];

    public $dokumenUpload;

    public ?string $dokumenLama = null;

    public ?int $redirectGuruId = null;

    public function boot(PelanggaranGuruService $service): void
    {
        $this->pelanggaranGuruService = $service;
    }

    public function mount(?int $id = null): void
    {
        $this->isEdit = $id !== null;

        $guruIdParam = request()->query('guru_id');
        if ($guruIdParam && Guru::where('id', $guruIdParam)->exists()) {
            $this->redirectGuruId = (int) $guruIdParam;
        }

        if ($id) {
            $pelanggaran = $this->pelanggaranGuruService->find($id);
            if (! $pelanggaran) {
                abort(404);
            }

            $this->form->setPelanggaran($pelanggaran);
            $this->dokumenLama = $pelanggaran->dokumen_file;
        } else {
            $this->form->tanggal = date('Y-m-d');
            if ($this->redirectGuruId) {
                $this->form->guru_id = (string) $this->redirectGuruId;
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
            $this->pelanggaranGuruService->update($this->form->pelanggaranId, $data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran guru berhasil diperbarui.');
        } else {
            $this->pelanggaranGuruService->create($data, $this->dokumenUpload);
            session()->flash('success', 'Data pelanggaran guru baru berhasil dicatat.');
        }

        $this->redirectRoute('pelanggaran-guru.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.pelanggaran.guru.pelanggaran-guru-form');
    }
}
