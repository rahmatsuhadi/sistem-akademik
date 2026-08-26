<?php

namespace App\Livewire\Presensi;

use App\Models\Presensi;
use App\Services\PresensiService;
use Livewire\Component;

class PresensiForm extends Component
{
    public int $jadwalId;

    public string $tanggal = '';

    public ?int $guruId = null;

    public array $statuses = [];

    public array $semuaGuru = [];

    public array $optionsStatus = [];

    public array $kelasJadwal = [];

    public bool $sudahTerpresensi = false;

    public function mount(int $jadwalId, PresensiService $service): void
    {
        $this->jadwalId = $jadwalId;
        $this->tanggal = now()->toDateString();
        $this->optionsStatus = Presensi::statusList();

        $jadwal = $service->getJadwal($jadwalId);
        abort_unless($jadwal, 404, 'Jadwal tidak ditemukan.');

        $this->kelasJadwal = $jadwal->kelases->map(fn($jk) => $jk->kelas?->nama)->filter()->toArray();

        // Default santri status 'H'
        $santris = $service->getSantriForJadwal($jadwalId);
        $existing = $service->getExistingStatuses($jadwalId, $this->tanggal);
        $this->sudahTerpresensi = count($existing) > 0;
        foreach ($santris as $santri) {
            $this->statuses[$santri->id] = $existing[$santri->id] ?? Presensi::STATUS_HADIR;
        }

        $this->semuaGuru = $service->listGuruForSelect();

        // Auto-select guru: bila jadwal punya guru_id sama dengan guru user login
        $myGuruId = $service->getGuruIdForUser(auth()->id());
        $this->guruId = $jadwal->guru_id ?? $myGuruId;
    }

    public function updatedTanggal(PresensiService $service): void
    {
        $existing = $service->getExistingStatuses($this->jadwalId, $this->tanggal);
        $this->sudahTerpresensi = count($existing) > 0;
        foreach (array_keys($this->statuses) as $santriId) {
            $this->statuses[$santriId] = $existing[$santriId] ?? Presensi::STATUS_HADIR;
        }
    }

    public function save(PresensiService $service): void
    {
        $this->validate([
            'tanggal' => ['required', 'date'],
            'guruId' => ['nullable', 'exists:guru,id'],
            'statuses' => ['array', 'min:1'],
            'statuses.*' => ['required', 'in:H,A,S,I,T'],
        ]);

        $service->saveBatch(
            $this->jadwalId,
            $this->tanggal,
            $this->guruId,
            array_map('strval', $this->statuses),
            (int) auth()->id()
        );

        session()->flash('success', 'Presensi berhasil disimpan.');
        $this->dispatch('presensiSaved');
    }

    public function render(PresensiService $service)
    {
        return view('livewire.presensi.presensi-form', [
            'jadwal' => $service->getJadwal($this->jadwalId),
            'santris' => $service->getSantriForJadwal($this->jadwalId),
        ]);
    }
}
