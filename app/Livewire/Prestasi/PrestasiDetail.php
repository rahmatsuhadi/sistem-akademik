<?php

namespace App\Livewire\Prestasi;

use App\Models\PrestasiSantri;
use App\Services\PrestasiSantriService;
use Livewire\Component;

class PrestasiDetail extends Component
{
    private PrestasiSantriService $prestasiService;

    public int $prestasiId;

    public ?PrestasiSantri $prestasi = null;

    public function boot(PrestasiSantriService $service): void
    {
        $this->prestasiService = $service;
    }

    public function mount(int $id): void
    {
        $this->prestasiId = $id;
        $prestasi = $this->prestasiService->find($id);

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
