<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\AnggotaKelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class KenaikanKelasService
{
    public function getSantriForPromotion(int $sourceKelasId, int $sourceTahunAjaranId): Collection
    {
        return AnggotaKelas::query()
            ->where('kelas_id', $sourceKelasId)
            ->where('tahun_ajaran_id', $sourceTahunAjaranId)
            ->where('status', 'aktif')
            ->with('santri')
            ->get();
    }

    public function processBulkPromotion(int $sourceKelasId, int $sourceTahunAjaranId, int $targetTahunAjaranId, array $santriActions): array
    {
        $targetTa = TahunAjaran::findOrFail($targetTahunAjaranId);
        $userId = auth()->id();
        $today = now()->toDateString();
        $startDate = $targetTa->tanggal_mulai ? $targetTa->tanggal_mulai->toDateString() : $today;

        return DB::transaction(function () use ($sourceKelasId, $sourceTahunAjaranId, $targetTa, $santriActions, $userId, $today, $startDate) {
            $processedCount = 0;
            $newMembers = [];

            foreach ($santriActions as $item) {
                $santriId = (int) $item['santri_id'];
                $action = $item['action'];
                $targetKelasId = ! empty($item['target_kelas_id']) ? (int) $item['target_kelas_id'] : null;
                $catatan = $item['catatan'] ?? null;

                $sourceRecord = AnggotaKelas::query()
                    ->where('santri_id', $santriId)
                    ->where('kelas_id', $sourceKelasId)
                    ->where('tahun_ajaran_id', $sourceTahunAjaranId)
                    ->where('status', 'aktif')
                    ->first();

                if ($sourceRecord) {
                    $sourceRecord->update([
                        'status' => $action,
                        'tanggal_selesai' => $today,
                        'alasan' => $catatan,
                        'updated_by' => $userId,
                    ]);
                }

                // Bersihkan record aktif sebelumnya di tahun ajaran target jika pernah diproses
                AnggotaKelas::query()
                    ->where('santri_id', $santriId)
                    ->where('tahun_ajaran_id', $targetTa->id)
                    ->where('status', 'aktif')
                    ->delete();

                if (in_array($action, ['naik', 'tinggal'], true) && $targetKelasId) {
                    $newMembers[] = [
                        'santri_id' => $santriId,
                        'kelas_id' => $targetKelasId,
                        'tahun_ajaran_id' => $targetTa->id,
                        'status' => 'aktif',
                        'tanggal_mulai' => $startDate,
                        'tanggal_selesai' => null,
                        'alasan' => $catatan,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    Santri::where('id', $santriId)->update(['kelas_id' => $targetKelasId]);
                } else {
                    Santri::where('id', $santriId)->update(['kelas_id' => null]);
                }

                $processedCount++;
            }

            if (! empty($newMembers)) {
                foreach (array_chunk($newMembers, 200) as $chunk) {
                    AnggotaKelas::insert($chunk);
                }
            }

            auditLog($targetTa, AuditAction::BULK_CREATE, "Kenaikan kelas massal dari kelas ID {$sourceKelasId} ke tahun ajaran {$targetTa->tahun}", [
                'source_kelas_id' => $sourceKelasId,
                'source_tahun_ajaran_id' => $sourceTahunAjaranId,
                'target_tahun_ajaran_id' => $targetTa->id,
                'total_processed' => $processedCount,
            ]);

            return [
                'success' => true,
                'total_processed' => $processedCount,
                'errors' => [],
            ];
        });
    }

    public function revertOrAdjustPlacement(int $anggotaKelasId, ?int $newKelasId = null, bool $cancelOnly = false): bool
    {
        return DB::transaction(function () use ($anggotaKelasId, $newKelasId, $cancelOnly) {
            $anggota = AnggotaKelas::findOrFail($anggotaKelasId);

            if ($cancelOnly) {
                $santriId = $anggota->santri_id;
                $anggota->delete();
                Santri::where('id', $santriId)->update(['kelas_id' => null]);
                return true;
            }

            if ($newKelasId) {
                $anggota->update([
                    'kelas_id' => $newKelasId,
                    'updated_by' => auth()->id(),
                ]);
                Santri::where('id', $anggota->santri_id)->update(['kelas_id' => $newKelasId]);
                return true;
            }

            return false;
        });
    }
}
