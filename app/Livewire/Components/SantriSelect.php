<?php

namespace App\Livewire\Components;

use App\Models\Santri;
use Livewire\Attributes\Modelable;
use Livewire\Component;

class SantriSelect extends Component
{
    #[Modelable]
    public $value = '';

    public string $label = 'Santri';

    public bool $required = false;

    public ?string $placeholder = 'Ketik nama santri atau NIS...';

    public ?array $selectedSantri = null;

    public function mount($value = null): void
    {
        if ($value !== null) {
            $this->value = $value;
        }
        $this->loadSelectedSantri();
    }

    public function updatedValue(): void
    {
        $this->loadSelectedSantri();
    }

    protected function loadSelectedSantri(): void
    {
        if (! empty($this->value)) {
            $this->selectedSantri = Santri::query()
                ->select('id', 'nama', 'nis', 'kelas_kmi')
                ->find($this->value)
                ?->toArray();
        } else {
            $this->selectedSantri = null;
        }
    }

    public function cariSantri(string $keyword = ''): array
    {
        $keyword = trim($keyword);
        $query = Santri::query()
            ->select('id', 'nama', 'nis', 'kelas_kmi')
            ->orderBy('nama')
            ->limit(15);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('nis', 'like', "%{$keyword}%");
            });
        }

        return $query->get()->toArray();
    }

    public function render()
    {
        $initialOptions = Santri::query()
            ->select('id', 'nama', 'nis', 'kelas_kmi')
            ->orderBy('nama')
            ->limit(15)
            ->get()
            ->toArray();

        return view('livewire.components.santri-select', [
            'initialOptions' => $initialOptions,
        ]);
    }
}
