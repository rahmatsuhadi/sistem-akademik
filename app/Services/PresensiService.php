<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Presensi;
use App\Models\Santri;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PresensiService
{
    /**
     * Ambil daftar santri untuk satu slot jadwal.
     * Kelas jadwal memakai format '1B', '2B', dst., sedangkan santri memakai
     * '1'..'6' (kelas_kmi). Kita ambil karakter pertama untuk memetakannya.
     */
    public function getSantriForJadwal(int $jadwalId): Collection
    {
        $jadwal = Jadwal::with('kelases')->find($jadwalId);
        abort_unless($jadwal, 404, 'Jadwal tidak ditemukan.');

        $kelasKmi = $jadwal->kelases
            ->pluck('kelas_kmi')
            ->map(fn (string $kelas) => mb_substr(trim($kelas), 0, 1))
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        return Santri::query()
            ->whereIn('kelas_kmi', $kelasKmi)
            ->orderBy('nama')
            ->get();
    }

    /**
     * Ambil satu slot jadwal beserta relasi untuk konteks halaman input.
     */
    public function getJadwal(int $jadwalId): ?Jadwal
    {
        return Jadwal::with(['guru', 'kelases'])->find($jadwalId);
    }

    /**
     * Daftar slot jadwal (untuk halaman pemilihan presensi).
     */
    public function getJadwalOptions(?string $hari = null, ?string $kelas = null, ?string $search = null): Collection
    {
        return Jadwal::with(['guru', 'kelases'])
            ->when($hari, fn ($q) => $q->where('hari', $hari))
            ->when($kelas, function ($q) use ($kelas) {
                $q->whereHas('kelases', fn ($sub) => $sub->where('kelas_kmi', $kelas));
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('mata_pelajaran', 'like', "%{$search}%")
                        ->orWhereHas('guru', fn ($g) => $g->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jam_mulai')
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

        return DB::transaction(function () use ($jadwalId, $tanggal, $guruId, $presensiData, $userId) {
            $now = now();

            foreach ($presensiData as $santriId => $status) {
                $existing = Presensi::query()
                    ->where('santri_id', (int) $santriId)
                    ->where('jadwal_id', $jadwalId)
                    ->where('tanggal', $tanggal)
                    ->first();

                if ($existing) {
                    $existing->forceFill([
                        'status' => $status,
                        'guru_id' => $guruId,
                        'updated_by' => $userId,
                        'updated_at' => $now,
                    ])->save();
                } else {
                    Presensi::create([
                        'santri_id' => (int) $santriId,
                        'jadwal_id' => $jadwalId,
                        'guru_id' => $guruId,
                        'tanggal' => $tanggal,
                        'status' => $status,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                    ]);
                }
            }

            return true;
        });
    }

    /**
     * Rekap presensi multi-filter untuk Admin (US-18).
     */
    public function getRekap(?string $mulai = null, ?string $selesai = null, ?string $kelas = null, ?string $search = null): Collection
    {
        return Presensi::query()
            ->with(['santri', 'jadwal.guru', 'jadwal.kelases', 'guru'])
            ->forKelas($kelas)
            ->betweenTanggal($mulai, $selesai)
            ->when($search, fn ($q) => $q->whereHas('santri', fn ($sub) => $sub->where('nama', 'like', "%{$search}%")))
            ->orderBy('tanggal', 'desc')
            ->orderBy('jadwal_id')
            ->get();
    }
}
