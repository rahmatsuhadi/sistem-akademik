<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\JadwalKelas;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class JadwalService
{
    public static function listHari(): array
    {
        return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    }

    /**
     * Data jadwal.
     */
    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Jadwal::query()
            ->with(['guru', 'kbm', 'kelases.kelas'])
            ->hari($filters['hari'] ?? null)
            ->forKbm($filters['kbm_id'] ?? null)
            ->forKelas($filters['kelas_id'] ?? null)
            ->forGuru($filters['guru_id'] ?? null)
            ->search($filters['search'] ?? null)
            ->orderBy('hari')
            ->paginate($perPage);
    }

    /**
     * Hitung jumlah slot terisi 
     */
    public function countFiltered(array $filters = []): int
    {
        return Jadwal::query()
            ->hari($filters['hari'] ?? null)
            ->forKbm($filters['kbm_id'] ?? null)
            ->forKelas($filters['kelas_id'] ?? null)
            ->search($filters['search'] ?? null)
            ->count();
    }

    /**
     * Ambil seluruh jadwal by hari 
     */
    public function getByHari(string $hari, ?int $kelasId = null, ?string $search = null): Collection
    {
        return Jadwal::query()
            ->with(['guru', 'kbm', 'kelases.kelas'])
            ->hari($hari)
            ->forKelas($kelasId)
            ->search($search)
            ->get();
    }

    /**
     * Ambil semua KBM beserta jadwalnya (jika ada) untuk hari & kelas tertentu.
     */
    public function getMatrixByHari(string $hari, ?int $kelasId = null, ?string $search = null): \Illuminate\Database\Eloquent\Collection
    {
        return \App\Models\Kbm::query()
            ->search($search)
            ->with(['jadwals' => function ($q) use ($hari, $kelasId, $search) {
                $q->with(['guru', 'kelases.kelas'])
                    ->hari($hari)
                    ->forKelas($kelasId)
                    ->search($search);
            }])
            ->orderBy('id')
            ->get();
    }

    /**
     * Ambil jadwal by guru
     */
    public function getByGuru(int $guruId, ?string $hari = null): Collection
    {
        return Jadwal::query()
            ->with(['guru', 'kbm', 'kelases.kelas'])
            ->forGuru($guruId)
            ->hari($hari)
            ->orderBy('hari')
            ->get();
    }

    public function find(int $id): ?Jadwal
    {
        return Jadwal::with(['guru', 'kbm', 'kelases.kelas'])->find($id);
    }

    /**
     * Simpan jadwal baru 
     * @param array $data
     * @param array<int> $kelases Array of kelas_id
     */
    public function create(array $data, array $kelases): Jadwal
    {
        return DB::transaction(function () use ($data, $kelases) {
            $jadwal = Jadwal::create($data);

            $cleanKelasIds = array_filter(array_map('intval', $kelases));
            if (!empty($cleanKelasIds)) {
                $now = now();
                $insertData = array_map(fn ($kId) => [
                    'jadwal_id' => $jadwal->id,
                    'kelas_id' => $kId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $cleanKelasIds);
                JadwalKelas::insert($insertData);
            }

            return $jadwal->load(['guru', 'kbm', 'kelases.kelas']);
        });
    }

    public function update(int $id, array $data, array $kelases): ?Jadwal
    {
        $jadwal = $this->find($id);
        if (! $jadwal) {
            return null;
        }

        return DB::transaction(function () use ($jadwal, $data, $kelases) {
            $jadwal->update($data);

            $jadwal->kelases()->delete();

            $cleanKelasIds = array_filter(array_map('intval', $kelases));
            if (!empty($cleanKelasIds)) {
                $now = now();
                $insertData = array_map(fn ($kId) => [
                    'jadwal_id' => $jadwal->id,
                    'kelas_id' => $kId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $cleanKelasIds);
                JadwalKelas::insert($insertData);
            }

            return $jadwal->load(['guru', 'kbm', 'kelases.kelas']);
        });
    }

    /**
     * Simpan jadwal dengan mekanisme overwrite jika sudah ada jadwal untuk (kelas_id, hari, kbm_id).
     */
    public function saveWithOverwrite(array $data, array $kelases): Jadwal
    {
        return DB::transaction(function () use ($data, $kelases) {
            $hari = $data['hari'];
            $kbmId = (int) $data['kbm_id'];
            $cleanKelasIds = array_filter(array_map('intval', $kelases));

            // Cari apakah ada jadwal eksisting untuk kombi (hari, kbm_id, kelas_id)
            $existingJadwalIds = JadwalKelas::query()
                ->whereIn('kelas_id', $cleanKelasIds)
                ->whereHas('jadwal', function ($q) use ($hari, $kbmId) {
                    $q->where('hari', $hari)->where('kbm_id', $kbmId);
                })
                ->pluck('jadwal_id')
                ->unique();

            if ($existingJadwalIds->isNotEmpty()) {
                // Update jadwal eksisting pertama
                $targetId = $existingJadwalIds->first();
                $jadwal = $this->update($targetId, $data, $cleanKelasIds);

                // Hapus jadwal lain yang juga bentrok jika ada
                $otherIds = $existingJadwalIds->reject(fn ($id) => $id === $targetId);
                foreach ($otherIds as $otherId) {
                    $this->delete($otherId);
                }

                return $jadwal;
            }

            return $this->create($data, $cleanKelasIds);
        });
    }

    /**
     * Hapus jadwal.
     */
    public function delete(int $id): bool
    {
        $jadwal = $this->find($id);
        if (! $jadwal) {
            return false;
        }

        return DB::transaction(function () use ($jadwal) {
            $jadwal->kelases()->delete();
            return (bool) $jadwal->delete();
        });
    }
}
