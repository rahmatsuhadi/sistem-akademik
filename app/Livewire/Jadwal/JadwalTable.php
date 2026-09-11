<?php

namespace App\Livewire\Jadwal;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kbm;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Services\JadwalService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class JadwalTable extends Component
{
    private JadwalService $jadwalService;

    #[Url]
    public ?int $selectedKelasId = null;

    #[Url]
    public string $activeHari = 'Senin';

    #[Url]
    public string $search = '';

    // Modal state
    public bool $showModal = false;

    public ?int $editingJadwalId = null;

    public string $formHari = 'Senin';

    public ?int $formKbmId = null;

    public string $formMataPelajaran = '';

    public string $formBuku = '';

    public string $pengajarType = 'guru'; // 'guru' or 'text'

    public ?int $formGuruId = null;

    public string $formPengajarLabel = '';

    public array $formKelasIds = [];

    protected array $validationAttributes = [
        'formHari' => 'Hari',
        'formKbmId' => 'Slot jam KBM',
        'formMataPelajaran' => 'Mata pelajaran',
        'formBuku' => 'Buku / Kitab',
        'formGuruId' => 'Pengajar',
        'formPengajarLabel' => 'Label pengajar',
        'formKelasIds' => 'Target kelas',
    ];

    protected function rules(): array
    {
        return [
            'formHari' => 'required|string',
            'formKbmId' => 'required|exists:kbm,id',
            'formMataPelajaran' => 'required|string|max:255',
            'formBuku' => 'nullable|string|max:255',
            'pengajarType' => 'required|in:guru,text',
            'formGuruId' => 'required_if:pengajarType,guru|nullable|exists:guru,id',
            'formPengajarLabel' => 'required_if:pengajarType,text|nullable|string|max:255',
            'formKelasIds' => 'required|array|min:1',
            'formKelasIds.*' => 'exists:kelas,id',
        ];
    }

    public function boot(JadwalService $service): void
    {
        $this->jadwalService = $service;
    }

    public function mount(?int $kelasId = null): void
    {
        if ($this->selectedKelasId === null) {
            if ($kelasId) {
                $this->selectedKelasId = $kelasId;
            } else {
                $this->selectedKelasId = Kelas::query()->orderBy('id')->value('id');
            }
        }
    }

    public function setHari(string $hari): void
    {
        if (in_array($hari, JadwalService::listHari(), true)) {
            $this->activeHari = $hari;
        }
    }

    public function selectKelas(?int $kelasId): void
    {
        $this->selectedKelasId = $kelasId;
    }

    public function resetFilters(): void
    {
        $this->search = '';
    }

    public function openCreateModal(?int $kbmId = null): void
    {
        $this->resetValidation();
        $this->editingJadwalId = null;
        $this->formHari = $this->activeHari;
        $this->formKbmId = $kbmId;
        $this->formMataPelajaran = '';
        $this->formBuku = '';
        $this->pengajarType = 'guru';
        $this->formGuruId = null;
        $this->formPengajarLabel = '';
        $this->formKelasIds = $this->selectedKelasId ? [$this->selectedKelasId] : [];
        $this->showModal = true;
    }

    public function openEditModal(int $jadwalId): void
    {
        $this->resetValidation();
        $jadwal = Jadwal::with('kelases')->find($jadwalId);
        if (! $jadwal) {
            return;
        }

        $this->editingJadwalId = $jadwal->id;
        $this->formHari = $jadwal->hari;
        $this->formKbmId = $jadwal->kbm_id;
        $this->formMataPelajaran = $jadwal->mata_pelajaran;
        $this->formBuku = $jadwal->buku ?? '';

        if ($jadwal->guru_id) {
            $this->pengajarType = 'guru';
            $this->formGuruId = $jadwal->guru_id;
            $this->formPengajarLabel = '';
        } else {
            $this->pengajarType = 'text';
            $this->formGuruId = null;
            $this->formPengajarLabel = $jadwal->pengajar_label ?? '';
        }

        $this->formKelasIds = $jadwal->kelases->pluck('kelas_id')->toArray();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate();

        $activeTa = TahunAjaran::active()->first();

        $data = [
            'hari' => $this->formHari,
            'kbm_id' => $this->formKbmId,
            'mata_pelajaran' => $this->formMataPelajaran,
            'buku' => $this->formBuku ?: null,
            'guru_id' => $this->pengajarType === 'guru' ? $this->formGuruId : null,
            'pengajar_label' => $this->pengajarType === 'text' ? $this->formPengajarLabel : null,
            'tahun_ajaran_id' => $activeTa?->id,
        ];

        if ($this->editingJadwalId) {
            $existing = Jadwal::find($this->editingJadwalId);
            $data['tahun_ajaran_id'] = $existing?->tahun_ajaran_id ?? $activeTa?->id;
            $this->jadwalService->update($this->editingJadwalId, $data, $this->formKelasIds);
            session()->flash('message', 'Jadwal berhasil diperbarui.');
        } else {
            $this->jadwalService->saveWithOverwrite($data, $this->formKelasIds);
            session()->flash('message', 'Jadwal berhasil disimpan.');
        }

        $this->showModal = false;
    }

    public function deleteJadwal(int $jadwalId): void
    {
        $this->jadwalService->delete($jadwalId);
        session()->flash('message', 'Jadwal berhasil dihapus.');
    }

    #[Computed]
    public function kelases()
    {
        return Kelas::query()->orderBy('id')->get();
    }

    #[Computed]
    public function gurus()
    {
        return Guru::query()->orderBy('nama')->get();
    }

    #[Computed]
    public function allKbms()
    {
        return Kbm::query()->orderBy('id')->get();
    }

    public function render()
    {
        $kbms = collect();
        if ($this->selectedKelasId) {
            $kbms = $this->jadwalService->getMatrixByHari($this->activeHari, $this->selectedKelasId, $this->search);
        }

        return view('livewire.jadwal.jadwal-table', [
            'kelases' => $this->kelases(),
            'gurus' => $this->gurus(),
            'allKbms' => $this->allKbms(),
            'listHari' => JadwalService::listHari(),
            'kbms' => $kbms,
        ]);
    }
}
