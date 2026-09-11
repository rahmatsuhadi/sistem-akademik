<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\AnggotaKelas;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\Santri;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Collection;

class PresensiService
{
    /**
     * Ambil daftar santri untuk satu slot jadwal.
     * Mengambil santri melalui AnggotaKelas aktif pada tanggal presensi dengan fallback ke santris.kelas_id.
     */
    public function getSantriForJadwal(int $jadwalId, ?string $tanggal = null, ?string $search = null): Collection
    {
        $jadwal = Jadwal::with('kelases')->find($jadwalId);
        abort_unless($jadwal, 404, 'Jadwal tidak ditemukan.');

        $kelasIds = $jadwal->kelases
            ->pluck('kelas_id')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $date = $tanggal ?? now()->toDateString();
        $tahunAjaranId = $jadwal->tahun_ajaran_id ?? TahunAjaran::query()->active()->value('id');

        if ($tahunAjaranId) {
            $santriIds = AnggotaKelas::query()
                ->whereIn('kelas_id', $kelasIds)
                ->where('tahun_ajaran_id', $tahunAjaranId)
                ->activeAtDate($date)
                ->pluck('santri_id')
                ->toArray();

            if (! empty($santriIds)) {
                return Santri::query()
                    ->whereIn('id', $santriIds)
                    ->search($search)
                    ->orderBy('nama')
                    ->get();
            }
        }

        return Santri::query()
            ->whereIn('kelas_id', $kelasIds)
            ->search($search)
            ->orderBy('nama')
            ->get();
    }

    /**
     * Ambil satu slot jadwal beserta relasi untuk konteks halaman input.
     */
    public function getJadwal(int $jadwalId): ?Jadwal
    {
        return Jadwal::with(['guru', 'kbm', 'kelases.kelas'])->find($jadwalId);
    }

    /**
     * Daftar slot jadwal (untuk halaman pemilihan presensi).
     */
    public function getJadwalOptions(?string $hari = null, $kelasId = null, ?string $search = null): Collection
    {
        $taId = TahunAjaran::active()->value('id');

        return Jadwal::with(['guru', 'kbm', 'kelases.kelas'])
            ->forTahunAjaran($taId)
            ->when($hari, fn ($q) => $q->where('hari', $hari))
            ->when($kelasId, function ($q) use ($kelasId) {
                $q->whereHas('kelases', fn ($sub) => $sub->where('kelas_id', $kelasId));
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('mata_pelajaran', 'like', "%{$search}%")
                        ->orWhereHas('guru', fn ($g) => $g->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('kbm_id')
            ->get();
    }

    /**
     * Status presensi yang sudah tercatat untuk satu jadwal pada tanggal tertentu,
     * dikembalikan sebagai [santri_id => status].
     */
    public function getExistingStatuses(int $jadwalId, string $tanggal): array
    {
        return Presensi::query()
            ->forJadwal($jadwalId)
            ->tanggal($tanggal)
            ->get()
            ->pluck('status', 'santri_id')
            ->toArray();
    }

    /**
     * Kumpulan jadwal_id yang sudah memiliki catatan presensi pada tanggal tertentu.
     *
     * @return array<int>
     */
    public function getFilledJadwalIds(string $tanggal): array
    {
        return Presensi::query()
            ->where('tanggal', $tanggal)
            ->distinct()
            ->pluck('jadwal_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Guru (profil) milik user yang sedang login, untuk auto-select pengajar.
     */
    public function getGuruIdForUser(int $userId): ?int
    {
        return Guru::query()->where('user_id', $userId)->value('id');
    }

    /**
     * Daftar guru untuk dropdown [id => nama].
     */
    public function listGuruForSelect(): array
    {
        return Guru::query()->orderBy('nama')->pluck('nama', 'id')->toArray();
    }

    /**
     * Simpan batch presensi untuk satu jadwal & tanggal.
     *
     * @param  array<int, string>  $presensiData  [santri_id => status]
     */
    public function saveBatch(int $jadwalId, string $tanggal, ?int $guruId, array $presensiData, int $userId): bool
    {
        if (empty($presensiData)) {
            return false;
        }

        $existingStatuses = $this->getExistingStatuses($jadwalId, $tanggal);
        $isCreate = empty($existingStatuses);
        $updatedCount = 0;

        if (! $isCreate) {
            foreach ($presensiData as $santriId => $status) {
                if (! isset($existingStatuses[$santriId]) || $existingStatuses[$santriId] !== $status) {
                    $updatedCount++;
                }
            }

            if ($updatedCount === 0) {
                return true;
            }
        }

        $now = now();
        $rows = [];
        $activeTaId = TahunAjaran::active()->value('id');

        foreach ($presensiData as $santriId => $status) {
            $rows[] = [
                'santri_id' => (int) $santriId,
                'jadwal_id' => $jadwalId,
                'guru_id' => $guruId,
                'tahun_ajaran_id' => $activeTaId,
                'tanggal' => $tanggal,
                'status' => $status,
                'created_by' => $userId,
                'updated_by' => $userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Presensi::upsert(
            $rows,
            ['santri_id', 'jadwal_id', 'tanggal'],
            ['status', 'guru_id', 'tahun_ajaran_id', 'updated_by', 'updated_at']
        );

        $jadwal = Jadwal::with('kelases.kelas')->find($jadwalId);
        if ($jadwal) {
            $kelasNama = $jadwal->nama_kelas_formatted;
            $total = count($presensiData);

            if ($isCreate) {
                auditLog(
                    $jadwal,
                    AuditAction::BULK_CREATE,
                    "Presensi {$jadwal->mata_pelajaran} (Kelas {$kelasNama}) tanggal {$tanggal} tercatat ({$total} santri tercatat)",
                    [
                        'module' => 'presensi_bulk',
                        'count' => $total,
                        'jadwal_id' => $jadwalId,
                        'tanggal' => $tanggal,
                        'guru_id' => $guruId,
                    ]
                );
            } else {
                auditLog(
                    $jadwal,
                    AuditAction::BULK_UPDATE,
                    "Memperbarui presensi {$jadwal->mata_pelajaran} (Kelas {$kelasNama}) tanggal {$tanggal} ({$updatedCount} santri diperbarui)",
                    [
                        'module' => 'presensi_bulk',
                        'count' => $updatedCount,
                        'jadwal_id' => $jadwalId,
                        'tanggal' => $tanggal,
                        'guru_id' => $guruId,
                    ]
                );
            }
        }

        return true;
    }

    /**
     * Rekap presensi multi-filter untuk Admin (US-18).
     */
    public function getRekap(?string $mulai = null, ?string $selesai = null, ?string $kelas = null, ?string $search = null): Collection
    {
        $taId = TahunAjaran::active()->value('id');

        return Presensi::query()
            ->with(['santri', 'jadwal.guru', 'jadwal.kelases', 'guru'])
            ->forTahunAjaran($taId)
            ->forKelas($kelas)
            ->betweenTanggal($mulai, $selesai)
            ->when($search, fn ($q) => $q->whereHas('santri', fn ($sub) => $sub->where('nama', 'like', "%{$search}%")))
            ->orderBy('tanggal', 'desc')
            ->orderBy('jadwal_id')
            ->get();
    }
}
