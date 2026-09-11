<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\AnggotaKelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MutasiKelasService
{
    public function pindahKelas(int $santriId, int $targetKelasId, string $tanggalEfektif, ?string $alasan = null): bool
    {
        $activeTa = TahunAjaran::query()->active()->first();
        if (! $activeTa) {
            throw new RuntimeException('Tidak ada tahun ajaran yang sedang aktif.');
        }

        return DB::transaction(function () use ($santriId, $targetKelasId, $tanggalEfektif, $alasan, $activeTa) {
            $userId = auth()->id();

            $current = AnggotaKelas::query()
                ->where('santri_id', $santriId)
                ->where('tahun_ajaran_id', $activeTa->id)
                ->where('status', 'aktif')
                ->first();

            if ($current && (int) $current->kelas_id === (int) $targetKelasId) {
                throw new RuntimeException('Santri sudah terdaftar di kelas tujuan tersebut.');
            }

            $closingDate = Carbon::parse($tanggalEfektif)->subDay()->toDateString();

            // Pastikan semua record aktif santri pada tahun ajaran aktif ini ditutup
            AnggotaKelas::query()
                ->where('santri_id', $santriId)
                ->where('tahun_ajaran_id', $activeTa->id)
                ->where('status', 'aktif')
                ->update([
                    'status' => 'pindah',
                    'tanggal_selesai' => $closingDate,
                    'updated_by' => $userId,
                ]);

            $newAnggota = AnggotaKelas::create([
                'santri_id' => $santriId,
                'kelas_id' => $targetKelasId,
                'tahun_ajaran_id' => $activeTa->id,
                'status' => 'aktif',
                'tanggal_mulai' => $tanggalEfektif,
                'tanggal_selesai' => null,
                'alasan' => $alasan,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            Santri::where('id', $santriId)->update(['kelas_id' => $targetKelasId]);

            auditLog($newAnggota, AuditAction::UPDATE, "Mutasi pindah kelas santri ID {$santriId} ke kelas ID {$targetKelasId}", [
                'santri_id' => $santriId,
                'source_kelas_id' => $current?->kelas_id,
                'target_kelas_id' => $targetKelasId,
                'tanggal_efektif' => $tanggalEfektif,
                'alasan' => $alasan,
            ]);

            return true;
        });
    }

    public function pindahKelasBatch(array $santriIds, int $targetKelasId, string $tanggalEfektif, ?string $alasan = null): int
    {
        return DB::transaction(function () use ($santriIds, $targetKelasId, $tanggalEfektif, $alasan) {
            $count = 0;
            foreach ($santriIds as $santriId) {
                if ($this->pindahKelas((int) $santriId, $targetKelasId, $tanggalEfektif, $alasan)) {
                    $count++;
                }
            }
            return $count;
        });
    }
}
