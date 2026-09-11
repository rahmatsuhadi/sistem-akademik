<?php

namespace App\Services;

use App\Models\Kelas;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class KelasService
{
    /**
     * Ambil data kelas dengan pagination dan filter pencarian.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Kelas::query()
            ->with(['waliKelas'])
            ->withCount(['santris', 'jadwalKelases'])
            ->search($filters['search'] ?? null)
            ->orderBy('nama')
            ->paginate($perPage);
    }

    /**
     * Ambil semua kelas untuk keperluan select / dropdown.
     */
    public function listForSelect(): array
    {
        return Kelas::query()
            ->orderBy('nama')
            ->pluck('nama', 'id')
            ->toArray();
    }

    /**
     * Ambil seluruh list kelas.
     */
    public function getAll(): Collection
    {
        return Kelas::query()
            ->with('waliKelas')
            ->orderBy('nama')
            ->get();
    }

    /**
     * Cari kelas berdasarkan ID.
     */
    public function find(int $id): ?Kelas
    {
        return Kelas::with(['waliKelas'])->find($id);
    }

    /**
     * Simpan data kelas baru.
     */
    public function create(array $data): Kelas
    {
        return Kelas::create([
            'nama' => $data['nama'],
            'wali_kelas_id' => ! empty($data['wali_kelas_id']) ? $data['wali_kelas_id'] : null,
        ]);
    }

    /**
     * Update data kelas.
     */
    public function update(int $id, array $data): bool
    {
        $kelas = $this->find($id);
        if (! $kelas) {
            return false;
        }

        return $kelas->update([
            'nama' => $data['nama'],
            'wali_kelas_id' => ! empty($data['wali_kelas_id']) ? $data['wali_kelas_id'] : null,
        ]);
    }

    /**
     * Hapus kelas.
     */
    public function delete(int $id): bool
    {
        $kelas = $this->find($id);
        if (! $kelas) {
            return false;
        }

        return (bool) $kelas->delete();
    }

    /**
     * Cek apakah suatu kelas merupakan tingkat akhir (misal kelas 6 di KMI).
     */
    public function isTingkatAkhir(int $id): bool
    {
        $kelas = $this->find($id);
        if (! $kelas) {
            return false;
        }

        // Kelas tingkat akhir di KMI memiliki angka dasar 6 (misal '6', '6B', '6C')
        return (bool) preg_match('/(^|\D)6($|\D)/i', $kelas->nama);
    }
}
