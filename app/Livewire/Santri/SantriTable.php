<?php

namespace App\Livewire\Santri;

use App\Services\SantriService;
use Livewire\Component;
use Livewire\WithPagination;

class SantriTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $kelasKmi = '';

    public string $kelasUmum = '';

    public string $satuanPendidikan = '';

    public array $selected = [];

    public array $kelasKmiOptions = [];

    public array $kelasUmumOptions = [];

    public array $satuanOptions = [];

    protected $listeners = ['santriSaved' => '$refresh'];

    public function mount(SantriService $service): void
    {
        $this->kelasKmiOptions = $service::kelasKmi();
        $this->kelasUmumOptions = $service::kelasUmum();
        $this->satuanOptions = $service::satuanPendidikan();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['kelasKmi', 'kelasUmum', 'satuanPendidikan', 'search'], true)) {
            $this->selected = [];
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'kelasKmi', 'kelasUmum', 'satuanPendidikan', 'selected']);
        $this->resetPage();
    }

    public function delete(SantriService $service, $id): void
    {
        $service->delete((int) $id);
        $this->selected = array_values(array_diff($this->selected, [(int) $id]));
        $this->dispatch('santriDeleted');
        session()->flash('success', 'Data santri berhasil dihapus.');
    }

    public function render(SantriService $service)
    {
        $data = $service->all([
            'search' => $this->search,
            'kelas_kmi' => $this->kelasKmi,
            'kelas_umum' => $this->kelasUmum,
            'satuan_pendidikan' => $this->satuanPendidikan,
        ]);

        return view('livewire.santri.santri-table', [
            'santris' => $data,
        ]);
    }
}