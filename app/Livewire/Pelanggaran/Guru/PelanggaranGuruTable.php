<?php

namespace App\Livewire\Pelanggaran\Guru;

use App\Services\GuruService;
use App\Services\PelanggaranGuruService;
use Livewire\Component;
use Livewire\WithPagination;

class PelanggaranGuruTable extends Component
{
    use WithPagination;

    private PelanggaranGuruService $pelanggaranGuruService;

    public string $search = '';

    public string $bagian = '';

    public array $bagianOptions = [];

    protected $listeners = ['pelanggaranSaved' => '$refresh'];

    public function boot(PelanggaranGuruService $service): void
    {
        $this->pelanggaranGuruService = $service;
    }

    public function mount(): void
    {
        $this->bagianOptions = GuruService::bagian();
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

    public function delete($id): void
    {
        $this->pelanggaranGuruService->delete((int) $id);
        $this->dispatch('pelanggaranDeleted');
        session()->flash('success', 'Data pelanggaran guru berhasil dihapus.');
    }

    public function render()
    {
        $pelanggarans = $this->pelanggaranGuruService->all([
            'search' => $this->search,
            'bagian' => $this->bagian,
        ]);

        return view('livewire.pelanggaran.guru.pelanggaran-guru-table', [
            'pelanggarans' => $pelanggarans,
        ]);
    }
}
