<?php

namespace App\Livewire\Presensi;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Services\JadwalService;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class PresensiJadwalTable extends Component
{
    #[Url]
    public ?int $selectedKelasId = null;

    #[Url]
    public string $activeHari = 'Senin';

    #[Url]
    public string $search = '';

    public function mount(): void
    {
        $dayMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        $today = Carbon::now()->format('l');
        if (isset($dayMap[$today]) && ! request()->has('activeHari')) {
            $this->activeHari = $dayMap[$today];
        }
    }

    public function setHari(string $hari): void
    {
        if (in_array($hari, JadwalService::listHari(), true)) {
            $this->activeHari = $hari;
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->selectedKelasId = null;
    }

    #[Computed]
    public function kelases()
    {
        return Kelas::query()->orderBy('id')->get();
    }

    public function canUserAbsen(Jadwal $jadwal): bool
    {
        $user = auth()->user();

        return $user ? $user->can('absen', $jadwal) : false;
    }

    public function render()
    {
        $taId = TahunAjaran::active()->value('id');

        $query = Jadwal::query()
            ->with(['guru', 'kbm', 'kelases.kelas'])
            ->forTahunAjaran($taId)
            ->hari($this->activeHari)
            ->forKelas($this->selectedKelasId)
            ->search($this->search)
            ->orderBy('kbm_id');

        $jadwals = $query->get();

        return view('livewire.presensi.presensi-jadwal-table', [
            'jadwals' => $jadwals,
            'kelases' => $this->kelases(),
            'listHari' => JadwalService::listHari(),
        ]);
    }
}
