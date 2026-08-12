<?php

namespace App\Livewire\Jadwal;

use App\Services\GuruService;
use App\Services\JadwalService;
use Livewire\Component;
use Livewire\WithPagination;

class JadwalIndex extends Component
{
    use WithPagination;

    public string $view = 'grid'; // grid | list

    public string $hari = '';

    public string $kelas = '';

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [
        'hari' => '',
        'kbm_ke' => '',
        'jam_mulai' => '',
        'jam_selesai' => '',
        'mata_pelajaran' => '',
        'buku' => '',
        'guru_id' => '',
        'pengajar_label' => '',
    ];

    public array $kelases = [];

    public array $semuaGuru = [];

    public array $optionsHari = [];

    public array $optionsKbm = [];

    public array $optionsKelas = [];

    public function mount(JadwalService $service, GuruService $guruService): void
    {
        $this->optionsHari = $service::listHari();
        $this->optionsKbm = $service::listKbmSlots();
        $this->optionsKelas = $service::listKelas();
        $this->semuaGuru = $guruService->listForSelect();
        $this->hari = $this->optionsHari[0] ?? 'Senin';
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['hari', 'kelas', 'search'])) {
            $this->resetPage();
        }
    }

    public function updatedView(string $value): void
    {
        if ($value === 'grid' && ! in_array($this->hari, $this->optionsHari, true)) {
            $this->hari = $this->optionsHari[0] ?? 'Senin';
        }
    }

    public function toggleKelas(string $kelas): void
    {
        if (in_array($kelas, $this->kelases, true)) {
            $this->kelases = array_values(array_diff($this->kelases, [$kelas]));
        } else {
            $this->kelases[] = $kelas;
        }
    }

    public function updatedFormKbmKe(): void
    {
        $slot = $this->optionsKbm[$this->form['kbm_ke']] ?? null;
        if ($slot) {
            $this->form['jam_mulai'] = $slot['jam_mulai'];
            $this->form['jam_selesai'] = $slot['jam_selesai'];
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showForm = true;
    }

    public function edit(int $id, JadwalService $service): void
    {
        $jadwal = $service->find($id);
        abort_unless($jadwal, 404);

        $this->editingId = $id;
        $this->form = array_intersect_key($jadwal->only(array_keys($this->form)), $this->form);
        $this->form['guru_id'] = $this->form['guru_id'] ?? '';
        $this->form['pengajar_label'] = $this->form['pengajar_label'] ?? '';
        $this->kelases = $jadwal->kelases->pluck('kelas_kmi')->toArray();
        $this->showForm = true;
    }

    public function rules(): array
    {
        return [
            'form.hari' => ['required', 'string', 'in:' . implode(',', $this->optionsHari)],
            'form.kbm_ke' => ['required', 'string', 'in:' . implode(',', array_keys($this->optionsKbm))],
            'form.jam_mulai' => ['nullable', 'date_format:H:i'],
            'form.jam_selesai' => ['nullable', 'date_format:H:i', 'after:form.jam_mulai'],
            'form.mata_pelajaran' => ['required', 'string', 'max:255'],
            'form.buku' => ['nullable', 'string', 'max:255'],
            'form.guru_id' => ['nullable', 'integer', 'exists:gurus,id'],
            'form.pengajar_label' => ['nullable', 'string', 'max:255'],
            'kelases' => ['array', 'min:1'],
            'kelases.*' => ['required', 'string', 'in:' . implode(',', $this->optionsKelas)],
        ];
    }

    public function messages(): array
    {
        return [
            'form.mata_pelajaran.required' => 'Mata pelajaran wajib diisi.',
            'kelases.min' => 'Pilih minimal satu kelas untuk jadwal ini.',
            'form.jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }

    public function normalizeJam(): void
    {
        foreach (['jam_mulai', 'jam_selesai'] as $field) {
            if (filled($this->form[$field])) {
                $this->form[$field] = substr(trim($this->form[$field]), 0, 5);
            }
        }
    }

    public function save(JadwalService $service): void
    {
        $this->normalizeJam();
        $this->validate();

        $data = $this->form;
        $data['guru_id'] = filled($data['guru_id']) ? (int) $data['guru_id'] : null;

        $kelas = array_values(array_filter($this->kelases, fn ($k) => filled($k)));

        if ($this->editingId) {
            $service->update((int) $this->editingId, $data, $kelas);
            $this->dispatch('jadwalUpdated');
            $this->showForm = false;
            $this->resetForm();
            session()->flash('success', 'Jadwal berhasil diperbarui.');
        } else {
            $service->create($data, $kelas);
            $this->dispatch('jadwalCreated');
            $this->showForm = false;
            $this->resetForm();
            session()->flash('success', 'Jadwal baru berhasil ditambahkan.');
        }
    }

    public function delete(int $id, JadwalService $service): void
    {
        $service->delete($id);
        $this->dispatch('jadwalDeleted');
        session()->flash('success', 'Jadwal berhasil dihapus.');
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'kelas']);
        $this->hari = $this->optionsHari[0] ?? 'Senin';
        $this->resetPage();
    }

    protected function resetForm(): void
    {
        $this->form = [
            'hari' => $this->hari ?: ($this->optionsHari[0] ?? 'Senin'),
            'kbm_ke' => array_key_first($this->optionsKbm) ?? '',
            'jam_mulai' => '',
            'jam_selesai' => '',
            'mata_pelajaran' => '',
            'buku' => '',
            'guru_id' => '',
            'pengajar_label' => '',
        ];
        $this->kelases = [];
        $this->resetValidation();
    }

    public function render(JadwalService $service, GuruService $guruService)
    {
        $this->optionsKbm = $service::listKbmSlots();
        $this->semuaGuru = $guruService->listForSelect();

        $hariOptions = $service::listHari();
        $kelasOptions = $service::listKelas();

        $filled = $service->countFiltered([
            'hari' => $this->hari,
            'kelas' => $this->kelas,
            'search' => $this->search,
        ]);

        $list = $service->all([
            'hari' => $this->view === 'list' ? $this->hari : null,
            'kelas' => $this->kelas,
            'search' => $this->search,
        ]);

        $gridBySession = $this->buildGrid($service, $kelasOptions);

        return view('livewire.jadwal.jadwal-index', [
            'list' => $list,
            'gridBySession' => $gridBySession,
            'filledCount' => $filled,
            'hariOptions' => $hariOptions,
            'kelasOptions' => $kelasOptions,
        ]);
    }

    protected function buildGrid(JadwalService $service, array $kelasOptions): array
    {
        $slots = $service::listKbmSlots();

        // Peta sesi: mengelompokkan slot ke blok waktu harian (pagi, siang, sore, malam)
        $groupMap = [
            'Pagi' => ['KBM 1', 'KBM 2', 'KBM 3', 'KBM 4'],
            'Siang' => ['KBM 5', 'KBM 6', 'IDHOFAH 1'],
            'Sore' => ['KBM 7', 'KBM 8', 'IDHOFAH 2'],
            'Malam' => ['BELAJAR MALAM'],
        ];

        $grid = [];
        foreach ($groupMap as $session => $sessionSlots) {
            $cells = [];
            foreach ($sessionSlots as $kbm) {
                $slot = $slots[$kbm] ?? ['jam_mulai' => '', 'jam_selesai' => ''];
                $cells[$kbm] = [
                    'jam_mulai' => $slot['jam_mulai'],
                    'jam_selesai' => $slot['jam_selesai'],
                    'items' => collect(),
                    'kelasDraft' => [],
                ];
            }

            if ($this->hari && in_array($this->hari, $this->optionsHari, true)) {
                $bySlot = $service->getByHari($this->hari)->groupBy('kbm_ke');
                foreach ($sessionSlots as $kbm) {
                    if ($bySlot->has($kbm)) {
                        $cells[$kbm]['items'] = $bySlot[$kbm];
                    }
                }
            }

            $grid[$session] = $cells;
        }

        // Hitung total slot terisi pada hari aktif (untuk indikator)
        $grid['_filled'] = collect($grid)
            ->except('_filled')
            ->flatten(1)
            ->sum(fn ($cell) => $cell['items']->count());

        return $grid;
    }
}