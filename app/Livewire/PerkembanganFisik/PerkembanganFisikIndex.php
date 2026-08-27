<?php

namespace App\Livewire\PerkembanganFisik;

use App\Models\Kelas;
use App\Models\Santri;
use App\Services\KelasService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PerkembanganFisikIndex extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 10;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search']);
        $this->resetPage();
    }

    public function render(KelasService $kelasService)
    {
        $kelases = $kelasService->all([
            'search' => $this->search,
        ], $this->perPage);

        $totalKelas = Kelas::count();
        $totalSantri = Santri::whereNotNull('kelas_id')->count();

        return view('livewire.perkembangan-fisik.perkembangan-fisik-index', [
            'kelases' => $kelases,
            'totalKelas' => $totalKelas,
            'totalSantri' => $totalSantri,
        ]);
    }
}
