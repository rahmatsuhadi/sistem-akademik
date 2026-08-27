<?php

namespace App\Livewire\Prestasi;

use App\Services\KelasService;
use App\Services\PrestasiSantriService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PrestasiTable extends Component
{
    use WithPagination;

    private PrestasiSantriService $prestasiService;

    private KelasService $kelasService;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $kelasKmi = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 10;

    public array $kelasKmiOptions = [];

    protected $listeners = ['prestasiSaved' => '$refresh'];

    public function boot(PrestasiSantriService $prestasiService, KelasService $kelasService): void
    {
        $this->prestasiService = $prestasiService;
        $this->kelasService = $kelasService;
    }

    public function mount(): void
    {
        $this->kelasKmiOptions = $this->kelasService->listForSelect();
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

    public function delete($id): void
    {
        $this->prestasiService->delete((int) $id);
        $this->dispatch('prestasiDeleted');
        session()->flash('success', 'Data prestasi berhasil dihapus.');
    }

    public function render()
    {
        $prestasis = $this->prestasiService->all([
            'search' => $this->search,
            'kelas_id' => $this->kelasKmi,
        ], $this->perPage);

        return view('livewire.prestasi.prestasi-table', [
            'prestasis' => $prestasis,
        ]);
    }
}
