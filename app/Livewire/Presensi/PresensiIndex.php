<?php

namespace App\Livewire\Presensi;

use App\Services\JadwalService;
use App\Services\PresensiService;
use Livewire\Component;

class PresensiIndex extends Component
{
    public string $hari = '';

    public string $kelas = '';

    public string $search = '';

    public string $tanggal = '';

    public array $hariOptions = [];

    public array $kelasOptions = [];

    public function mount(PresensiService $service): void
    {
        $this->hariOptions = JadwalService::listHari();
        $this->kelasOptions = JadwalService::listKelas();
        $this->tanggal = now()->toDateString();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['hari', 'kelas', 'search', 'tanggal'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['hari', 'kelas', 'search', 'tanggal']);
        $this->tanggal = now()->toDateString();
    }

    public function render(PresensiService $service)
    {
        $jadwals = $service->getJadwalOptions(
            $this->hari ?: null,
            $this->kelas ?: null,
            $this->search ?: null
        );

        $filledJadwalIds = $service->getFilledJadwalIds($this->tanggal ?: now()->toDateString());

        return view('livewire.presensi.presensi-index', [
            'jadwals' => $jadwals,
            'filledJadwalIds' => $filledJadwalIds,
        ]);
    }
}
