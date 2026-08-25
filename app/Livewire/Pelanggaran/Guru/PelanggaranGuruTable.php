<?php

namespace App\Livewire\Pelanggaran\Guru;

use App\Services\GuruService;
use App\Services\PelanggaranGuruService;
use Livewire\Component;
use Livewire\WithPagination;

class PelanggaranGuruTable extends Component
{
    use WithPagination;

    public string $search = '';

    public string $bagian = '';

    public array $bagianOptions = [];

    protected $listeners = ['pelanggaranSaved' => '$refresh'];

    public function mount(GuruService $guruService): void
    {
        $this->bagianOptions = $guruService::bagian();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['bagian', 'search'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'bagian']);
        $this->resetPage();
    }

    public function delete(PelanggaranGuruService $service, $id): void
    {
        $service->delete((int) $id);
        $this->dispatch('pelanggaranDeleted');
        session()->flash('success', 'Data pelanggaran guru berhasil dihapus.');
    }

    public function render(PelanggaranGuruService $service)
    {
        $pelanggarans = $service->all([
            'search' => $this->search,
            'bagian' => $this->bagian,
        ]);

        return view('livewire.pelanggaran.guru.pelanggaran-guru-table', [
            'pelanggarans' => $pelanggarans,
        ]);
    }
}
