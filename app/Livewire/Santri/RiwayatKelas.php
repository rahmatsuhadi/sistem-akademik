<?php

namespace App\Livewire\Santri;

use App\Services\SantriService;
use Livewire\Component;

class RiwayatKelas extends Component
{
    public int $santriId;

    public function mount(int $santriId): void
    {
        $this->santriId = $santriId;
    }

    public function render(SantriService $santriService)
    {
        return view('livewire.santri.riwayat-kelas', [
            'riwayat' => $santriService->getRiwayatKelas($this->santriId),
        ]);
    }
}
