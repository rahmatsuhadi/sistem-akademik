<?php

namespace App\Livewire\AuditLog;

use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class AuditLogTable extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $actionFilter = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 15;

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'actionFilter', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'actionFilter']);
        $this->resetPage();
    }

    public function render()
    {
        $logs = Activity::query()
            ->with(['causer', 'subject'])
            ->when($this->search, function ($query) {
                $query->where('description', 'like', '%' . $this->search . '%')
                      ->orWhere('log_name', 'like', '%' . $this->search . '%')
                      ->orWhereHasMorph('causer', '*', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->actionFilter, function ($query) {
                $query->where('event', $this->actionFilter);
            })
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.audit-log.audit-log-table', [
            'logs' => $logs,
        ]);
    }
}
