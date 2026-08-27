<?php

namespace App\Livewire\PerkembanganFisik;

use App\Helpers\DateHelper;
use App\Livewire\Forms\CatatFisikFormObject;
use App\Models\Kelas;
use App\Models\Santri;
use App\Services\PerkembanganFisikService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CatatFisik extends Component
{
    use WithPagination;

    public CatatFisikFormObject $form;

    private PerkembanganFisikService $fisikService;

    public Kelas $kelas;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public int $bulan = 0;

    #[Url(history: true)]
    public int $tahun = 0;

    #[Url(as: 'limit', history: true)]
    public int $perPage = 15;

    public function boot(PerkembanganFisikService $service): void
    {
        $this->fisikService = $service;
    }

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
        $this->form->resetFormData();
    }

    public function setTahun(int $tahun): void
    {
        $this->tahun = max(2000, min(2100, $tahun));
        $this->resetPage();
        $this->form->resetFormData();
    }

    public function updatedTahun(): void
    {
        if (! is_numeric($this->tahun) || $this->tahun < 2000 || $this->tahun > 2100) {
            $this->tahun = (int) date('Y');
        }

        $this->resetPage();
        $this->form->resetFormData();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function loadFormDataFor($santris): void
    {
        $santriIds = $santris->pluck('id');
        $fisikRecords = $this->fisikService->getExistingRecords($santriIds, $this->bulan, $this->tahun);
        $this->form->loadFormData($santriIds, $fisikRecords);
    }

    public function save(): void
    {
        $this->form->validate();

        $this->fisikService->saveBulk($this->kelas, $this->bulan, $this->tahun, $this->form->formData);

        session()->flash('message', 'Data fisik santri berhasil disimpan!');
    }

    public function render()
    {
        $santris = Santri::query()
            ->where('kelas_id', $this->kelas->id)
            ->search($this->search)
            ->orderBy('nama')
            ->paginate($this->perPage);

        $this->loadFormDataFor($santris);

        return view('livewire.perkembangan-fisik.catat-fisik', [
            'santris' => $santris,
            'daftarBulan' => DateHelper::getDaftarBulan(),
        ]);
    }
}
