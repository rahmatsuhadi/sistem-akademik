<?php

namespace App\Livewire\PerkembanganFisik;

use App\Helpers\DateHelper;
use App\Models\Kelas;
use App\Models\PerkembanganFisik;
use App\Models\Santri;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CatatFisik extends Component
{
    use WithPagination;

    // Validasi
    public const MIN_TB = 30;
    public const MAX_TB = 200;
    public const MIN_BB = 1;
    public const MAX_BB = 200;
    public const MAX_BMI_CAP = 999.99;

    // Threshold Gizi
    public const BMI_GIZI_KURANG_LIMIT = 18.5;
    public const BMI_NORMAL_LIMIT = 25.0;

    public Kelas $kelas;

    #[Url(history: true)]
    public string $search = '';

    #[Url(history: true)]
    public int $bulan = 0;

    #[Url(history: true)]
    public int $tahun = 0;

    #[Url(as: 'limit', history: true)]
    public int $perPage = 15;

    public array $formData = [];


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
        $this->formData = [];
    }

    public function setTahun(int $tahun): void
    {
        $this->tahun = max(2000, min(2100, $tahun));
        $this->resetPage();
        $this->formData = [];
    }

    public function updatedTahun(): void
    {
        if (! is_numeric($this->tahun) || $this->tahun < 2000 || $this->tahun > 2100) {
            $this->tahun = (int) date('Y');
        }

        $this->resetPage();
        $this->formData = [];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->formData = [];
    }

    public function loadFormDataFor($santris): void
    {
        $santriIds = $santris->pluck('id');

        $fisikRecords = PerkembanganFisik::query()
            ->whereIn('santri_id', $santriIds)
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('santri_id');

        foreach ($santriIds as $santriId) {
            if (! isset($this->formData[$santriId])) {
                $record = $fisikRecords->get($santriId);
                $this->formData[$santriId] = [
                    'tinggi_badan' => $record?->tinggi_badan ?? '',
                    'berat_badan' => $record?->berat_badan ?? '',
                ];
            }
        }
    }

    public function save(): void
    {
        $rules = [
            'formData.*.tinggi_badan' => 'nullable|numeric|min:' . self::MIN_TB . '|max:' . self::MAX_TB,
            'formData.*.berat_badan' => 'nullable|numeric|min:' . self::MIN_BB . '|max:' . self::MAX_BB,
        ];

        $messages = [
            'formData.*.tinggi_badan.numeric' => 'Tinggi badan harus angka.',
            'formData.*.tinggi_badan.min' => 'Min ' . self::MIN_TB . ' cm.',
            'formData.*.tinggi_badan.max' => 'Maks ' . self::MAX_TB . ' cm.',
            'formData.*.berat_badan.numeric' => 'Berat badan harus angka.',
            'formData.*.berat_badan.min' => 'Min ' . self::MIN_BB . ' kg.',
            'formData.*.berat_badan.max' => 'Maks ' . self::MAX_BB . ' kg.',
        ];

        $this->validate($rules, $messages);

        $records = [];
        $now = now();

        foreach ($this->formData as $santriId => $data) {
            $tb = filter_var($data['tinggi_badan'] ?? null, FILTER_VALIDATE_FLOAT);
            $bb = filter_var($data['berat_badan'] ?? null, FILTER_VALIDATE_FLOAT);

            if (($tb === false || $tb === null || $tb <= 0) && ($bb === false || $bb === null || $bb <= 0)) {
                continue;
            }

            $bmi = null;
            $statusGizi = null;

            if ($tb > 0 && $bb > 0) {
                $meter = $tb / 100;
                $calculatedBmi = round($bb / ($meter * $meter), 1);
                
                // Cap BMI to avoid MySQL decimal(5,2) out of range error
                $bmi = min($calculatedBmi, self::MAX_BMI_CAP);

                if ($bmi < self::BMI_GIZI_KURANG_LIMIT) {
                    $statusGizi = 'Gizi Kurang';
                } elseif ($bmi <= self::BMI_NORMAL_LIMIT) {
                    $statusGizi = 'Normal';
                } else {
                    $statusGizi = 'Gizi Lebih';
                }
            }

            $records[] = [
                'santri_id' => $santriId,
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
                'tinggi_badan' => $tb ?: null,
                'berat_badan' => $bb ?: null,
                'bmi' => $bmi,
                'status_gizi' => $statusGizi,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($records)) {
            PerkembanganFisik::upsert(
                $records,
                ['santri_id', 'bulan', 'tahun'],
                ['tinggi_badan', 'berat_badan', 'bmi', 'status_gizi', 'updated_at']
            );

            auditLog(
                $this->kelas,
                \App\Enums\AuditAction::BULK_UPDATE,
                "Mencatat/Update perkembangan fisik massal",
                [
                    'module' => 'perkembangan_fisik_bulk',
                    'count' => count($records),
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                    'jumlah_santri_diupdate' => count($records)
                ]
            );
        }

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
