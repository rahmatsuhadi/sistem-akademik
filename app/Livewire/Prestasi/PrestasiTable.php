<?php

namespace App\Livewire\Prestasi;

use App\Services\PrestasiSantriService;
use App\Services\SantriService;
use Livewire\Component;
use Livewire\WithPagination;

class PrestasiTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $kelasKmi = '';

    public array $kelasKmiOptions = [];

    protected $listeners = ['prestasiSaved' => '$refresh'];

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

    public function delete(PrestasiSantriService $service, $id): void
    {
        $service->delete((int) $id);
        $this->dispatch('prestasiDeleted');
        session()->flash('success', 'Data prestasi berhasil dihapus.');
    }

    public function render(PrestasiSantriService $service)
    {
        $prestasis = $service->all([
            'search' => $this->search,
            'kelas_kmi' => $this->kelasKmi,
        ]);

        return view('livewire.prestasi.prestasi-table', [
            'prestasis' => $prestasis,
        ]);
    }
}
