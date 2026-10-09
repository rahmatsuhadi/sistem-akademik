<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\AnggotaKelas;
use App\Models\TahunAjaran;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TahunAjaranService
{
    public function getActive(): ?TahunAjaran
    {
        return TahunAjaran::query()->active()->first();
    }

    public function getAll(): Collection
    {
        return TahunAjaran::query()->latest()->get();
    }

    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return TahunAjaran::query()
            ->when(! empty($filters['search']), function ($q) use ($filters) {
                $term = $filters['search'];
                $q->where('tahun', 'like', "%{$term}%");
            })
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): TahunAjaran
    {
        return DB::transaction(function () use ($data) {
            $ta = TahunAjaran::create($data);

            auditLog($ta, AuditAction::CREATE, "Menambahkan tahun ajaran {$ta->tahun} semester {$ta->semester}", [
                'tahun' => $ta->tahun,
                'semester' => $ta->semester,
            ]);

            return $ta;
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $ta = TahunAjaran::findOrFail($id);
            $oldData = $ta->toArray();
            $ta->update($data);

            auditLog($ta, AuditAction::UPDATE, "Memperbarui tahun ajaran {$ta->tahun} semester {$ta->semester}", [
                'old' => $oldData,
                'new' => $data,
            ]);

            return true;
        });
    }

    public function hasOverlappingDates(string $startDate, string $endDate, ?int $excludeId = null): bool
    {
        $query = TahunAjaran::query()
            ->whereNotNull('tanggal_mulai')
            ->whereNotNull('tanggal_selesai')
            ->where('tanggal_mulai', '<=', $endDate)
            ->where('tanggal_selesai', '>=', $startDate);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function activate(int $id, bool $autoRollover = true): bool
    {
        return DB::transaction(function () use ($id, $autoRollover) {
            $ta = TahunAjaran::findOrFail($id);

            TahunAjaran::query()->where('id', '!=', $id)->update(['is_active' => false]);
            $ta->update(['is_active' => true]);

            $rolloverCount = 0;
            if ($ta->semester === 'genap' && $autoRollover) {
                $hasExisting = AnggotaKelas::query()->where('tahun_ajaran_id', $id)->exists();
                if (! $hasExisting) {
                    $rolloverCount = $this->rolloverRombelFromGanjil($id);
                }
            }

            auditLog($ta, AuditAction::UPDATE, "Mengaktifkan tahun ajaran {$ta->tahun} semester {$ta->semester}", [
                'auto_rollover' => $autoRollover,
                'rollover_count' => $rolloverCount,
            ]);

            return true;
        });
    }

    public function rolloverRombelFromGanjil(int $genapTahunAjaranId): int
    {
        $genap = TahunAjaran::findOrFail($genapTahunAjaranId);

        $ganjil = TahunAjaran::query()
            ->where('tahun', $genap->tahun)
            ->where('semester', 'ganjil')
            ->first();

        if (! $ganjil) {
            return 0;
        }

        $activeMembers = AnggotaKelas::query()
            ->where('tahun_ajaran_id', $ganjil->id)
            ->where('status', 'aktif')
            ->get();

        $startDate = $genap->tanggal_mulai ? $genap->tanggal_mulai->toDateString() : now()->toDateString();
        $userId = auth()->id();

        $now = now();
        $inserts = [];
        foreach ($activeMembers as $member) {
            $inserts[] = [
                'santri_id' => $member->santri_id,
                'kelas_id' => $member->kelas_id,
                'tahun_ajaran_id' => $genap->id,
                'status' => 'aktif',
                'tanggal_mulai' => $startDate,
                'tanggal_selesai' => null,
                'alasan' => 'Rollover otomatis dari semester ganjil',
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (! empty($inserts)) {
            foreach (array_chunk($inserts, 200) as $chunk) {
                AnggotaKelas::insert($chunk);
            }

            auditLog($genap, AuditAction::BULK_CREATE, "Rollover rombel ganjil ke genap tahun {$genap->tahun}", [
                'source_tahun_ajaran_id' => $ganjil->id,
                'target_tahun_ajaran_id' => $genap->id,
                'count' => count($inserts),
            ]);
        }

        return count($inserts);
    }
}
