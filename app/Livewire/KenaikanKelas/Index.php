<?php

namespace App\Livewire\KenaikanKelas;

use App\Services\KelasService;
use App\Services\KenaikanKelasService;
use App\Services\TahunAjaranService;
use Livewire\Component;

class Index extends Component
{
    public int $step = 1;

    public ?int $sourceTahunAjaranId = null;

    public ?int $sourceKelasId = null;

    public ?int $targetTahunAjaranId = null;

    public ?int $defaultTargetKelasId = null;

    public bool $isTingkatAkhir = false;

    public array $santriRows = [];

    public function mount(TahunAjaranService $taService): void
    {
        $activeTa = $taService->getActive();
        if ($activeTa) {
            $this->sourceTahunAjaranId = $activeTa->id;
        }
    }

    public function updatedSourceKelasId($value, KelasService $kelasService): void
    {
        $this->isTingkatAkhir = $value ? $kelasService->isTingkatAkhir((int) $value) : false;
        if ($this->isTingkatAkhir) {
            $this->defaultTargetKelasId = null;
        }
    }

    public function loadSantri(KenaikanKelasService $kenaikanService, KelasService $kelasService): void
    {
        $this->validate([
            'sourceTahunAjaranId' => 'required|integer',
            'sourceKelasId' => 'required|integer',
            'targetTahunAjaranId' => 'required|integer|different:sourceTahunAjaranId',
            'defaultTargetKelasId' => 'nullable|integer',
        ], [
            'sourceTahunAjaranId.required' => 'Tahun ajaran asal wajib dipilih.',
            'sourceKelasId.required' => 'Kelas asal wajib dipilih.',
            'targetTahunAjaranId.required' => 'Tahun ajaran tujuan wajib dipilih.',
            'targetTahunAjaranId.different' => 'Tahun ajaran tujuan harus berbeda dengan tahun ajaran asal.',
        ]);

        $this->isTingkatAkhir = $kelasService->isTingkatAkhir($this->sourceKelasId);

        $santriList = $kenaikanService->getSantriForPromotion(
            $this->sourceKelasId,
            $this->sourceTahunAjaranId
        );

        if ($santriList->isEmpty()) {
            session()->flash('error', 'Tidak ditemukan santri aktif pada kelas dan tahun ajaran asal terpilih.');
            return;
        }

        $defaultAction = $this->isTingkatAkhir ? 'lulus' : 'naik';
        $defaultTarget = $this->isTingkatAkhir ? null : $this->defaultTargetKelasId;

        $this->santriRows = [];
        foreach ($santriList as $item) {
            $this->santriRows[] = [
                'santri_id' => $item->santri_id,
                'nama' => $item->santri->nama ?? '-',
                'nis' => $item->santri->nis ?? '-',
                'action' => $defaultAction,
                'target_kelas_id' => $defaultTarget,
                'catatan' => $this->isTingkatAkhir ? 'Lulus tingkat akhir' : '',
            ];
        }

        $this->step = 2;
    }

    public function updatedSantriRows($value, $key): void
    {
        // If action changed to tinggal, default target class to source class
        if (str_ends_with($key, '.action')) {
            $index = explode('.', $key)[0];
            if ($value === 'tinggal' && empty($this->santriRows[$index]['target_kelas_id'])) {
                $this->santriRows[$index]['target_kelas_id'] = $this->sourceKelasId;
            } elseif (in_array($value, ['lulus', 'keluar'], true)) {
                $this->santriRows[$index]['target_kelas_id'] = null;
            }
        }
    }

    public function backToStep1(): void
    {
        $this->step = 1;
    }

    public function proceedToPreview(): void
    {
        // Validate each row in step 2
        foreach ($this->santriRows as $index => $row) {
            if (in_array($row['action'], ['naik', 'tinggal'], true) && empty($row['target_kelas_id'])) {
                $this->addError("santriRows.{$index}.target_kelas_id", 'Kelas tujuan wajib dipilih untuk status naik atau tinggal.');
                return;
            }
        }

        $this->step = 3;
    }

    public function backToStep2(): void
    {
        $this->step = 2;
    }

    public function executePromotion(KenaikanKelasService $kenaikanService): void
    {
        $result = $kenaikanService->processBulkPromotion(
            $this->sourceKelasId,
            $this->sourceTahunAjaranId,
            $this->targetTahunAjaranId,
            $this->santriRows
        );

        session()->flash('success', "Proses kenaikan kelas berhasil ({$result['total_processed']} santri diproses).");
        $this->reset(['step', 'sourceKelasId', 'defaultTargetKelasId', 'santriRows', 'isTingkatAkhir']);
        $this->step = 1;
    }

    public function render(TahunAjaranService $taService, KelasService $kelasService)
    {
        return view('livewire.kenaikan-kelas.index', [
            'tahunAjarans' => $taService->getAll(),
            'kelasList' => $kelasService->listForSelect(),
        ]);
    }
}
