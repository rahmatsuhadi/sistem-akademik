<?php

namespace App\Livewire\Santri;

use App\Models\Santri;
use App\Services\SantriService;
use Livewire\Component;

class SantriDetail extends Component
{
    public int $santriId;

    public ?Santri $santri = null;

    public function mount(SantriService $service, int $id): void
    {
        $this->santriId = $id;
        $santri = $service->find($id);

        if (! $santri) {
            abort(404);
        }

        $santri->load([
            'prestasi' => fn ($q) => $q->latest('tanggal'),
            'pelanggaran' => fn ($q) => $q->latest('tanggal'),
        ]);

        $this->santri = $santri;
    }

    public function render()
    {
        return view('livewire.santri.santri-detail');
    }
}
