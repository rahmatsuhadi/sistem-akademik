<?php

namespace App\Livewire\PerkembanganFisik;

use App\Helpers\DateHelper;
use App\Models\Kelas;
use App\Models\Santri;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class LihatFisik extends Component
{
    use WithPagination;

    public Kelas $kelas;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public int $bulan = 0;

    #[Url(history: true)]
    public int $tahun = 0;

    #[Url(as: 'limit', history: true)]
    public int $perPage = 15;

    public function mount($kelas): void
    {
        $this->kelas = $kelas instanceof Kelas ? $kelas : Kelas::with('waliKelas')->findOrFail($kelas);
        $this->kelas->loadMissing('waliKelas');

        if (! $this->bulan) {
            $this->bulan = (int) date('n');
        }

        if (! $this->tahun) {
            $this->tahun = (int) date('Y');
        }
    }

    public function setBulan(int $bulan): void
    {
        $this->bulan = $bulan;
        $this->resetPage();
    }

    public function setTahun(int $tahun): void
    {
        $this->tahun = max(2000, min(2100, $tahun));
        $this->resetPage();
    }

    public function updatedTahun(): void
    {
        if (! is_numeric($this->tahun) || $this->tahun < 2000 || $this->tahun > 2100) {
            $this->tahun = (int) date('Y');
        }

        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search']);
        $this->bulan = (int) date('n');
        $this->tahun = (int) date('Y');
        $this->resetPage();
    }

    public function render()
    {
        $santris = Santri::query()
            ->where('kelas_id', $this->kelas->id)
            ->search($this->search)
            ->with(['perkembanganFisik' => function ($query) {
                $query->where('bulan', $this->bulan)
                    ->where('tahun', $this->tahun);
            }])
            ->orderBy('nama')
            ->paginate($this->perPage);

        return view('livewire.perkembangan-fisik.lihat-fisik', [
            'santris' => $santris,
            'daftarBulan' => DateHelper::getDaftarBulan(),
        ]);
    }
}
