<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\Kelas;
use App\Models\PerkembanganFisik;
use Illuminate\Support\Collection;

class PerkembanganFisikService
{
    public const MIN_TB = 30;

    public const MAX_TB = 200;

    public const MIN_BB = 1;

    public const MAX_BB = 200;

    public const MAX_BMI_CAP = 999.99;

    public const BMI_GIZI_KURANG_LIMIT = 18.5;

    public const BMI_NORMAL_LIMIT = 25.0;

    public function getExistingRecords(Collection|array $santriIds, int $bulan, int $tahun): Collection
    {
        return PerkembanganFisik::query()
            ->whereIn('santri_id', $santriIds)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->keyBy('santri_id');
    }

    public function saveBulk(Kelas $kelas, int $bulan, int $tahun, array $formData): int
    {
        $santriIds = array_keys($formData);
        $existingRecords = $this->getExistingRecords($santriIds, $bulan, $tahun);
        $isCreate = $existingRecords->isEmpty();
        $updatedCount = 0;

        $records = [];
        $now = now();

        foreach ($formData as $santriId => $data) {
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
                $bmi = min($calculatedBmi, self::MAX_BMI_CAP);

                if ($bmi < self::BMI_GIZI_KURANG_LIMIT) {
                    $statusGizi = 'Gizi Kurang';
                } elseif ($bmi <= self::BMI_NORMAL_LIMIT) {
                    $statusGizi = 'Normal';
                } else {
                    $statusGizi = 'Gizi Lebih';
                }
            }

            $tinggiBadanVal = $tb ?: null;
            $beratBadanVal = $bb ?: null;

            if (! $isCreate) {
                $existing = $existingRecords->get($santriId);
                if (! $existing ||
                    $existing->tinggi_badan !== $tinggiBadanVal ||
                    $existing->berat_badan !== $beratBadanVal ||
                    $existing->bmi !== $bmi ||
                    $existing->status_gizi !== $statusGizi
                ) {
                    $updatedCount++;
                }
            }

            $records[] = [
                'santri_id' => $santriId,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'tinggi_badan' => $tinggiBadanVal,
                'berat_badan' => $beratBadanVal,
                'bmi' => $bmi,
                'status_gizi' => $statusGizi,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (! $isCreate && $updatedCount === 0) {
            return 0;
        }

        if (! empty($records)) {
            PerkembanganFisik::upsert(
                $records,
                ['santri_id', 'bulan', 'tahun'],
                ['tinggi_badan', 'berat_badan', 'bmi', 'status_gizi', 'updated_at']
            );

            $total = count($records);

            if ($isCreate) {
                auditLog(
                    $kelas,
                    AuditAction::BULK_CREATE,
                    "Perkembangan fisik Kelas {$kelas->nama} periode {$bulan}/{$tahun} tercatat ({$total} santri tercatat)",
                    [
                        'module' => 'perkembangan_fisik_bulk',
                        'count' => $total,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                    ]
                );
            } else {
                auditLog(
                    $kelas,
                    AuditAction::BULK_UPDATE,
                    "Memperbarui perkembangan fisik Kelas {$kelas->nama} periode {$bulan}/{$tahun} ({$updatedCount} santri diperbarui)",
                    [
                        'module' => 'perkembangan_fisik_bulk',
                        'count' => $updatedCount,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                    ]
                );
            }
        }

        return count($records);
    }
}
