<?php

namespace App\Livewire\Pelanggaran\Santri;

use App\Models\PelanggaranSantri;
use App\Services\PelanggaranSantriService;
use Livewire\Component;

class PelanggaranSantriDetail extends Component
{
    public int $pelanggaranId;

    public ?PelanggaranSantri $pelanggaran = null;

    public function mount(PelanggaranSantriService $service, int $id): void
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
        return view('livewire.pelanggaran.santri.pelanggaran-santri-detail');
    }
}
