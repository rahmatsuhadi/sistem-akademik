<?php

namespace App\Livewire\TahunAjaran;

use App\Models\TahunAjaran;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $tahun = '';
    public string $semester = 'ganjil';
    public ?string $tanggal_mulai = null;
    public ?string $tanggal_selesai = null;
    public ?int $editingId = null;

    protected array $rules = [
        'tahun' => 'required|string',
        'semester' => 'required|in:ganjil,genap',
        'tanggal_mulai' => 'nullable|date',
        'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
    ];

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->editingId) {
            TahunAjaran::findOrFail($this->editingId)->update($validated);
        } else {
            TahunAjaran::create($validated);
        }

        $this->reset(['tahun', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'editingId']);
        session()->flash('message', 'Tahun Ajaran berhasil disimpan.');
    }

    public function activate(int $id): void
    {
        $ta = TahunAjaran::findOrFail($id);
        $ta->activate();
        session()->flash('message', 'Tahun Ajaran aktif berhasil diubah.');
    }

    public function render()
    {
        return view('livewire.tahun-ajaran.index', [
            'tahunAjarans' => TahunAjaran::latest()->paginate(10),
        ]);
    }
}
