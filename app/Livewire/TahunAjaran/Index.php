<?php

namespace App\Livewire\TahunAjaran;

use App\Services\TahunAjaranService;
use Illuminate\Validation\Rule;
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

    protected function rules(): array
    {
        return [
            'tahun' => [
                'required',
                'string',
                Rule::unique('tahun_ajarans', 'tahun')
                    ->where('semester', $this->semester)
                    ->ignore($this->editingId),
            ],
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ];
    }

    protected array $messages = [
        'tahun.unique' => 'Tahun ajaran dan semester tersebut sudah ada.',
    ];

    public function save(TahunAjaranService $service): void
    {
        $validated = $this->validate();

        if ($this->editingId) {
            $service->update($this->editingId, $validated);
        } else {
            $service->create($validated);
        }

        $this->reset(['tahun', 'semester', 'tanggal_mulai', 'tanggal_selesai', 'editingId']);
        session()->flash('message', 'Tahun Ajaran berhasil disimpan.');
    }

    public function activate(int $id, TahunAjaranService $service, bool $autoRollover = true): void
    {
        $service->activate($id, $autoRollover);
        session()->flash('message', 'Tahun Ajaran aktif berhasil diubah.');
    }

    public function render(TahunAjaranService $service)
    {
        return view('livewire.tahun-ajaran.index', [
            'tahunAjarans' => $service->paginate([], 10),
        ]);
    }
}
