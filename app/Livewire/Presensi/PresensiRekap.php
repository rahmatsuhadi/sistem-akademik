<?php

namespace App\Livewire\Presensi;

use App\Models\Presensi;
use App\Services\JadwalService;
use App\Services\PresensiService;
use Illuminate\Support\Collection;
use Livewire\Component;

class PresensiRekap extends Component
{
    public string $tanggalMulai = '';

    public string $tanggalSelesai = '';

    public string $kelas = '';

    public string $search = '';

    public array $kelasOptions = [];

    public array $statusLabels = [];

    public function mount(): void
    {
        $this->kelasOptions = JadwalService::listKelas();
        $this->statusLabels = Presensi::statusList();
        $this->tanggalMulai = now()->startOfMonth()->toDateString();
        $this->tanggalSelesai = now()->toDateString();
    }

    public function resetFilters(): void
    {
        $this->reset(['tanggalMulai', 'tanggalSelesai', 'kelas', 'search']);
    }

    public function render(PresensiService $service)
    {
        $rekap = $service->getRekap(
            $this->tanggalMulai ?: null,
            $this->tanggalSelesai ?: null,
            $this->kelas ?: null,
            $this->search ?: null
        );

        return view('livewire.presensi.presensi-rekap', [
            'rekap' => $rekap,
            'totals' => $this->calculateTotals($rekap),
        ]);
    }

    /**
     * Hitung total per status untuk seluruh data rekap.
     */
    protected function calculateTotals(Collection $rekap): array
    {
        $totals = array_fill_keys(array_keys(Presensi::statusList()), 0);

        foreach ($rekap as $presensi) {
            $totals[$presensi->status] = ($totals[$presensi->status] ?? 0) + 1;
        }

        return $totals;
    }
}
