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
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('tahun_ajarans', 'tahun')
                    ->where('semester', $this->semester)
                    ->ignore($this->editingId),
            ],
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ];
    }

    protected array $messages = [
        'tahun.unique' => 'Tahun ajaran dan semester tersebut sudah ada.',
        'tahun.regex' => 'Format tahun ajaran harus berupa 0000/0000 (contoh: 2023/2024).',
    ];

    public function save(TahunAjaranService $service): void
    {
        $validated = $this->validate();

        if ($service->hasOverlappingDates($validated['tanggal_mulai'], $validated['tanggal_selesai'], $this->editingId)) {
            $this->addError('tanggal_mulai', 'Rentang tanggal bersinggungan dengan tahun ajaran lain.');
            $this->addError('tanggal_selesai', 'Rentang tanggal bersinggungan dengan tahun ajaran lain.');
            return;
        }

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
