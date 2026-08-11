<?php

namespace App\Livewire\Guru;

use App\Services\GuruService;
use Livewire\Component;
use Livewire\WithPagination;

class GuruTable extends Component
{
    use WithPagination;

    public string $search = '';

    public $bagian = '';

    public $statusKepegawaian = '';

    public array $selected = [];

    public bool $confirmVisible = false;

    public ?int $deleteId = null;

    public array $bagianOptions = ['KMI', 'Riayah', 'TU', 'IT', 'Sekretaris', 'Teknik', 'Unit Usaha', 'Multimedia'];

    public array $statusOptions = ['Pengabdian', 'Kontrak', 'Tetap'];

    public function mount(GuruService $service): void
    {
        $this->bagianOptions = $service::bagian();
        $this->statusOptions = $service::statusKepegawaian();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['bagian', 'statusKepegawaian', 'search'])) {
            $this->selected = [];
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'bagian', 'statusKepegawaian', 'selected']);
    }

    public function confirmDelete($id): void
    {
        $this->deleteId = (int) $id;
        $this->confirmVisible = true;
    }

    public function cancelDelete(): void
    {
        $this->confirmVisible = false;
        $this->deleteId = null;
    }

    public function delete($id = null): void
    {
        $id = $id ?? $this->deleteId;
        abort_unless($id, 404);

        app(GuruService::class)->delete($id);
        $this->selected = array_values(array_diff($this->selected, [$id]));
        $this->confirmVisible = false;
        $this->deleteId = null;
        $this->dispatch('guruDeleted');
    }

    public function render(GuruService $service)
    {
        $data = $service->all([
            'search' => $this->search,
            'bagian' => $this->bagian,
            'status_kepegawaian' => $this->statusKepegawaian,
        ]);

        return view('livewire.guru.guru-table', [
            'gurus' => $data,
        ]);
    }
}