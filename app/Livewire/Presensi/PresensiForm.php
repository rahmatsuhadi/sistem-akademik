<?php

namespace App\Livewire\Presensi;

use App\Services\PresensiService;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class PresensiForm extends Component
{
    public int $jadwalId;

    #[Url]
    public string $search = '';

    public array $statuses = [];

    public string $tanggal = '';

    protected PresensiService $presensiService;

    public function boot(PresensiService $presensiService): void
    {
        $this->presensiService = $presensiService;
    }

    public function mount(int $jadwalId): void
    {
        $this->jadwalId = $jadwalId;
        $this->tanggal = Carbon::today()->toDateString();

        $santris = $this->presensiService->getSantriForJadwal($this->jadwalId, $this->tanggal);
        $existing = $this->presensiService->getExistingStatuses($this->jadwalId, $this->tanggal);

        foreach ($santris as $santri) {
            $this->statuses[$santri->id] = $existing[$santri->id] ?? 'H';
        }
    }

    public function setStatus(int $santriId, string $status): void
    {
        if (in_array($status, ['H', 'S', 'I', 'A'], true)) {
            $this->statuses[$santriId] = $status;
        }
    }

    public function save(): void
    {
        $userId = auth()->id();
        abort_unless($userId, 401, 'Unauthenticated');

        $jadwal = $this->jadwal();
        $guruId = $jadwal->guru_id;

        $this->presensiService->saveBatch(
            $this->jadwalId,
            $this->tanggal,
            $guruId,
            $this->statuses,
            (int) $userId
        );

        session()->flash('message', 'Data presensi berhasil disimpan.');
    }

    #[Computed]
    public function jadwal()
    {
        $jadwal = $this->presensiService->getJadwal($this->jadwalId);
        abort_unless($jadwal, 404, 'Jadwal tidak ditemukan.');
        return $jadwal;
    }

    #[Computed]
    public function counts()
    {
        $hadir = 0;
        $absen = 0;

        foreach ($this->statuses as $status) {
            if ($status === 'H') {
                $hadir++;
            } else {
                $absen++;
            }
        }

        return [
            'hadir' => $hadir,
            'absen' => $absen,
            'total' => count($this->statuses),
        ];
    }

    public function render()
    {
        $santris = $this->presensiService->getSantriForJadwal(
            $this->jadwalId,
            $this->tanggal,
            $this->search
        );

        return view('livewire.presensi.presensi-form', [
            'jadwal' => $this->jadwal(),
            'santris' => $santris,
            'counts' => $this->counts(),
        ]);
    }
}
