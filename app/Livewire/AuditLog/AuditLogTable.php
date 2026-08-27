<?php

namespace App\Livewire\AuditLog;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class AuditLogTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $actionFilter = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingActionFilter(): void
    {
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
            ->paginate(15);

        return view('livewire.audit-log.audit-log-table', [
            'logs' => $logs
        ]);
    }
}
