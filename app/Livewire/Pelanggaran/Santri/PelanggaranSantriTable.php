<?php

namespace App\Livewire\Pelanggaran\Santri;

use App\Services\PelanggaranSantriService;
use App\Services\SantriService;
use Livewire\Component;
use Livewire\WithPagination;

class PelanggaranSantriTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $kelasKmi = '';

    public array $kelasKmiOptions = [];

    protected $listeners = ['pelanggaranSaved' => '$refresh'];

    public function mount(SantriService $santriService): void
    {
        $this->kelasKmiOptions = $santriService::kelasKmi();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['kelasKmi', 'search'], true)) {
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
            'kelas_kmi' => $this->kelasKmi,
        ]);

        return view('livewire.pelanggaran.santri.pelanggaran-santri-table', [
            'pelanggarans' => $pelanggarans,
        ]);
    }
}
