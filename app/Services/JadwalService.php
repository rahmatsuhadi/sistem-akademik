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
    public function getByHari(string $hari, ?int $kelasId = null): Collection
    {
        return Jadwal::query()
            ->with(['guru', 'kbm', 'kelases.kelas'])
            ->hari($hari)
            ->forKelas($kelasId)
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

            foreach ($kelases as $kelasId) {
                if (!empty($kelasId)) {
                    JadwalKelas::create([
                        'jadwal_id' => $jadwal->id,
                        'kelas_id' => (int) $kelasId,
                    ]);
                }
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

            foreach ($kelases as $kelasId) {
                if (!empty($kelasId)) {
                    JadwalKelas::create([
                        'jadwal_id' => $jadwal->id,
                        'kelas_id' => (int) $kelasId,
                    ]);
                }
            }

            return $jadwal->load(['guru', 'kbm', 'kelases.kelas']);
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
