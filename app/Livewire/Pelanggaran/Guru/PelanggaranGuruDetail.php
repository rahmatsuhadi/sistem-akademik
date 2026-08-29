<?php

namespace App\Livewire\Pelanggaran\Guru;

use App\Models\PelanggaranGuru;
use App\Services\PelanggaranGuruService;
use Livewire\Component;

class PelanggaranGuruDetail extends Component
{
    public int $pelanggaranId;

    public ?PelanggaranGuru $pelanggaran = null;

    public function mount(PelanggaranGuruService $service, int $id): void
    {
        $this->pelanggaranId = $id;
        $pelanggaran = $service->find($id);

        if (! $pelanggaran) {
            abort(404);
        }

        $this->pelanggaran = $pelanggaran;
    }

    public function render()
    {
        return view('livewire.pelanggaran.guru.pelanggaran-guru-detail');
    }
}
