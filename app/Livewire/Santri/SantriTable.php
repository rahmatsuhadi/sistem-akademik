<?php

namespace App\Livewire\Santri;

use App\Models\Santri;
use App\Services\KelasService;
use App\Services\SantriService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class SantriTable extends Component
{
    use WithPagination;

    private SantriService $santriService;

    private KelasService $kelasService;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public string $kelasKmi = '';

    #[Url(history: true)]
    public string $kelasUmum = '';

    #[Url(history: true)]
    public string $satuanPendidikan = '';

    #[Url(as: 'limit', history: true)]
    public int $perPage = 10;

    public array $selected = [];

    public array $kelasKmiOptions = [];

    public array $kelasUmumOptions = [];

    public array $satuanOptions = [];

    protected $listeners = ['santriSaved' => '$refresh'];

    public function boot(SantriService $santriService, KelasService $kelasService): void
    {
        $this->santriService = $santriService;
        $this->kelasService = $kelasService;
    }

    public function mount(): void
    {
        $this->kelasKmiOptions = $this->kelasService->listForSelect();
        $this->kelasUmumOptions = SantriService::kelasUmum();
        $this->satuanOptions = SantriService::satuanPendidikan();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['kelasKmi', 'kelasUmum', 'satuanPendidikan', 'search', 'perPage'], true)) {
            $this->selected = [];
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'kelasKmi', 'kelasUmum', 'satuanPendidikan', 'selected']);
        $this->resetPage();
    }

    public function delete($id): void
    {
        $this->santriService->delete((int) $id);
        $this->selected = array_values(array_diff($this->selected, [(int) $id]));
        $this->dispatch('santriDeleted');
        session()->flash('success', 'Data santri berhasil dihapus.');
    }

    public function render()
    {
        $data = $this->santriService->all([
            'search' => $this->search,
            'kelas_id' => $this->kelasKmi,
            'kelas_umum' => $this->kelasUmum,
            'satuan_pendidikan' => $this->satuanPendidikan,
        ], $this->perPage);

        $totalSantri = Santri::count();
        $totalKelasKmi = count($this->kelasKmiOptions);
        $totalSatuan = count($this->satuanOptions);
        
        $santriLengkap = $totalSantri > 0 
            ? Santri::whereNotNull('nis')
                ->whereNotNull('nama_orang_tua')
                ->whereNotNull('nomor_telepon')
                ->count() 
            : 0;
            
        $persentaseLengkap = $totalSantri > 0 ? round(($santriLengkap / $totalSantri) * 100) : 0;

        return view('livewire.santri.santri-table', [
            'santris' => $data,
            'totalSantri' => $totalSantri,
            'totalKelasKmi' => $totalKelasKmi,
            'totalSatuan' => $totalSatuan,
            'persentaseLengkap' => $persentaseLengkap,
        ]);
    }
}