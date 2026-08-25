<?php

namespace App\Livewire\Prestasi;

use App\Models\PrestasiSantri;
use App\Services\PrestasiSantriService;
use Livewire\Component;

class PrestasiDetail extends Component
{
    public int $prestasiId;
    public ?PrestasiSantri $prestasi = null;

    public function mount(PrestasiSantriService $service, int $id): void
    {
        $this->prestasiId = $id;
        $prestasi = $service->find($id);

        if (! $prestasi) {
            abort(404);
        }

        $this->prestasi = $prestasi;
    }

    public function render()
    {
        return view('livewire.prestasi.prestasi-detail');
    }
}
