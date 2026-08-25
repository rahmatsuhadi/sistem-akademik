<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class UserTable extends Component
{
    use WithPagination;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $role = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 10;

    public array $roleOptions = [];

    protected $listeners = ['userSaved' => '$refresh'];

    public function mount(): void
    {
        $this->roleOptions = User::roles();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['role', 'search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'role']);
        $this->resetPage();
    }

    public function delete($id): void
    {
        $id = (int) $id;

        if ($id === auth()->id()) {
            session()->flash('error', 'Tidak bisa menghapus akun sendiri yang sedang aktif.');
            return;
        }

        $user = User::find($id);
        if ($user) {
            $user->delete();
            $this->dispatch('userDeleted');
            session()->flash('success', 'User berhasil dihapus.');
        }
    }

    public function render()
    {
        $query = User::query()
            ->when(!empty($this->search), function ($q) {
                $term = $this->search;
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when(!empty($this->role), fn ($q) => $q->where('role', $this->role))
            ->latest();

        $totalUsers = User::count();
        $totalAdmin = User::where('role', User::ROLE_ADMIN)->count();
        $totalGuru = User::where('role', User::ROLE_GURU)->count();

        return view('livewire.users.user-table', [
            'users' => $query->paginate($this->perPage),
            'totalUsers' => $totalUsers,
            'totalAdmin' => $totalAdmin,
            'totalGuru' => $totalGuru,
        ]);
    }
}

