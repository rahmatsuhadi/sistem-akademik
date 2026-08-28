<?php

namespace App\Livewire\Presensi;

use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\Santri;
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

    public function mount(int $jadwalId, \App\Services\PresensiService $presensiService): void
    {
        $this->jadwalId = $jadwalId;
        $this->tanggal = Carbon::today()->toDateString();

        $santris = $presensiService->getSantriForJadwal($this->jadwalId);
        $existing = $presensiService->getExistingStatuses($this->jadwalId, $this->tanggal);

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

    public function save(\App\Services\PresensiService $presensiService): void
    {
        $userId = auth()->id();
        abort_unless($userId, 401, 'Unauthenticated');

        $jadwal = $this->jadwal();
        $guruId = $jadwal->guru_id;

        $presensiService->saveBatch(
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
        return Jadwal::with(['guru', 'kbm', 'kelases.kelas'])->findOrFail($this->jadwalId);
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
        $jadwal = $this->jadwal();
        $kelasIds = $jadwal->kelases->pluck('kelas_id')->toArray();

        $santris = Santri::query()
            ->whereIn('kelas_id', $kelasIds)
            ->search($this->search)
            ->orderBy('nama')
            ->get();

        return view('livewire.presensi.presensi-form', [
            'jadwal' => $jadwal,
            'santris' => $santris,
            'counts' => $this->counts(),
        ]);
    }
}
