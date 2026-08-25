<?php

namespace App\Livewire\Components;

use App\Models\Guru;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class GuruSelect extends Component
{
    #[Modelable]
    public $value = '';

    public string $label = 'Guru / Ustadz';

    public bool $required = false;

    public ?string $placeholder = 'Ketik nama guru atau NIP...';

    public ?array $selectedGuru = null;

    public function mount($value = null): void
    {
        if ($value !== null) {
            $this->value = $value;
        }
        $this->loadSelectedGuru();
    }

    public function updatedValue(): void
    {
        $this->loadSelectedGuru();
    }

    protected function loadSelectedGuru(): void
    {
        if (! empty($this->value)) {
            $this->selectedGuru = Guru::query()
                ->select('id', 'nama', 'nip', 'bagian')
                ->find($this->value)
                ?->toArray();
        } else {
            $this->selectedGuru = null;
        }
    }

    public function cariGuru(string $keyword = ''): array
    {
        $keyword = trim($keyword);
        $query = Guru::query()
            ->select('id', 'nama', 'nip', 'bagian')
            ->orderBy('nama')
            ->limit(15);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('nip', 'like', "%{$keyword}%")
                    ->orWhere('bagian', 'like', "%{$keyword}%");
            });
        }

        return $query->get()->toArray();
    }

    public function render()
    {
        $initialOptions = Guru::query()
            ->select('id', 'nama', 'nip', 'bagian')
            ->orderBy('nama')
            ->limit(15)
            ->get()
            ->toArray();

        return view('livewire.components.guru-select', [
            'initialOptions' => $initialOptions,
        ]);
    }
}
