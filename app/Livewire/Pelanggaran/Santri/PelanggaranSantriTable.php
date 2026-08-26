<?php

namespace App\Livewire\Pelanggaran\Santri;

use App\Services\PelanggaranSantriService;
use App\Services\SantriService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PelanggaranSantriTable extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $kelasKmi = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 10;

    public array $kelasKmiOptions = [];

    protected $listeners = ['pelanggaranSaved' => '$refresh'];

    public function mount(SantriService $santriService, \App\Services\KelasService $kelasService): void
    {
        $this->kelasKmiOptions = $kelasService->listForSelect();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['kelasKmi', 'search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'kelasKmi']);
        $this->resetPage();
    }

    public function delete(PelanggaranSantriService $service, $id): void
    {
        $service->delete((int) $id);
        $this->dispatch('pelanggaranDeleted');
        session()->flash('success', 'Data pelanggaran santri berhasil dihapus.');
    }

    public function render(PelanggaranSantriService $service)
    {
        $pelanggarans = $service->all([
            'search' => $this->search,
            'kelas_id' => $this->kelasKmi,
        ], $this->perPage);

        return view('livewire.pelanggaran.santri.pelanggaran-santri-table', [
            'pelanggarans' => $pelanggarans,
        ]);
    }
}
