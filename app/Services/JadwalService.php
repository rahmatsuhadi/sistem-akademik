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

    public static function listKelas(): array
    {
        return ['1B', '2B', '3E', '4B', '5B', '6B'];
    }

    public static function listKbmSlots(): array
    {
        return [
            'KBM 1' => ['jam_mulai' => '07:00', 'jam_selesai' => '07:40'],
            'KBM 2' => ['jam_mulai' => '07:40', 'jam_selesai' => '08:20'],
            'KBM 3' => ['jam_mulai' => '08:50', 'jam_selesai' => '09:30'],
            'KBM 4' => ['jam_mulai' => '09:30', 'jam_selesai' => '10:10'],
            'KBM 5' => ['jam_mulai' => '10:30', 'jam_selesai' => '11:10'],
            'KBM 6' => ['jam_mulai' => '11:10', 'jam_selesai' => '11:50'],
            'IDHOFAH 1' => ['jam_mulai' => '12:30', 'jam_selesai' => '13:00'],
            'KBM 7' => ['jam_mulai' => '13:30', 'jam_selesai' => '14:10'],
            'KBM 8' => ['jam_mulai' => '14:10', 'jam_selesai' => '14:50'],
            'IDHOFAH 2' => ['jam_mulai' => '15:30', 'jam_selesai' => '16:00'],
            'BELAJAR MALAM' => ['jam_mulai' => '20:30', 'jam_selesai' => '21:30'],
        ];
    }

    /**
     * Data jadwal.
     */
    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Jadwal::query()
            ->with(['guru', 'kelases'])
            ->hari($filters['hari'] ?? null)
            ->forKelas($filters['kelas'] ?? null)
            ->forGuru($filters['guru_id'] ?? null)
            ->search($filters['search'] ?? null)
            ->orderBy('hari')
            ->orderBy('kbm_ke')
            ->paginate($perPage);
    }

    /**
     * Hitung jumlah slot terisi 
     */
    public function countFiltered(array $filters = []): int
    {
        return Jadwal::query()
            ->hari($filters['hari'] ?? null)
            ->forKelas($filters['kelas'] ?? null)
            ->search($filters['search'] ?? null)
            ->count();
    }

    /**
     * Ambil seluruh jadwal by hari 
     */
    public function getByHari(string $hari): Collection
    {
        return Jadwal::query()
            ->with(['guru', 'kelases'])
            ->hari($hari)
            ->get();
    }

    /**
     * Ambil jadwal by guru
     */
    public function getByGuru(int $guruId, ?string $hari = null): Collection
    {
        return Jadwal::query()
            ->with(['guru', 'kelases'])
            ->forGuru($guruId)
            ->hari($hari)
            ->orderBy('hari')
            ->orderBy('kbm_ke')
            ->get();
    }

    public function find(int $id): ?Jadwal
    {
        return Jadwal::with(['guru', 'kelases'])->find($id);
    }

    /**
     * Simpan jadwal baru 
     */
    public function create(array $data, array $kelases): Jadwal
    {
        return DB::transaction(function () use ($data, $kelases) {
            $slots = self::listKbmSlots();
            if (isset($data['kbm_ke']) && isset($slots[$data['kbm_ke']])) {
                $data['jam_mulai'] = $data['jam_mulai'] ?? $slots[$data['kbm_ke']]['jam_mulai'];
                $data['jam_selesai'] = $data['jam_selesai'] ?? $slots[$data['kbm_ke']]['jam_selesai'];
            }

            $jadwal = Jadwal::create($data);

            foreach ($kelases as $kelas) {
                if (filled($kelas)) {
                    JadwalKelas::create([
                        'jadwal_id' => $jadwal->id,
                        'kelas_kmi' => trim($kelas),
                    ]);
                }
            }

            return $jadwal->load(['guru', 'kelases']);
        });
    }

    public function update(int $id, array $data, array $kelases): ?Jadwal
    {
        $jadwal = $this->find($id);
        if (! $jadwal) {
            return null;
        }

        return DB::transaction(function () use ($jadwal, $data, $kelases) {
            $slots = self::listKbmSlots();
            if (isset($data['kbm_ke']) && isset($slots[$data['kbm_ke']])) {
                $data['jam_mulai'] = $data['jam_mulai'] ?? $slots[$data['kbm_ke']]['jam_mulai'];
                $data['jam_selesai'] = $data['jam_selesai'] ?? $slots[$data['kbm_ke']]['jam_selesai'];
            }

            $jadwal->update($data);

            $jadwal->kelases()->delete();

            foreach ($kelases as $kelas) {
                if (filled($kelas)) {
                    JadwalKelas::create([
                        'jadwal_id' => $jadwal->id,
                        'kelas_kmi' => trim($kelas),
                    ]);
                }
            }

            return $jadwal->load(['guru', 'kelases']);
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
