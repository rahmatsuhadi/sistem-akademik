<?php

namespace App\Services;

use App\Models\Kbm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class KbmService
{
    /**
     * Ambil data KBM dengan pagination dan pencarian.
     */
    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Kbm::query()
            ->withCount('jadwals')
            ->search($filters['search'] ?? null)
            ->orderBy('jam_mulai')
            ->paginate($perPage);
    }

    /**
     * Ambil list KBM untuk dropdown/select (id => 'Nama (Jam Mulai - Jam Selesai)').
     */
    public function listForSelect(): array
    {
        return Kbm::query()
            ->orderBy('jam_mulai')
            ->get()
            ->mapWithKeys(function ($kbm) {
                $label = "{$kbm->nama} ({$kbm->rentang_waktu})";

                return [$kbm->id => $label];
            })
            ->toArray();
    }

    /**
     * Ambil seluruh data KBM.
     */
    public function getAll(): Collection
    {
        return Kbm::query()
            ->orderBy('jam_mulai')
            ->get();
    }

    /**
     * Cari KBM berdasarkan ID.
     */
    public function find(int $id): ?Kbm
    {
        return Kbm::find($id);
    }

    /**
     * Simpan data KBM baru.
     */
    public function create(array $data): Kbm
    {
        return Kbm::create([
            'nama' => $data['nama'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
        ]);
    }

    /**
     * Update data KBM.
     */
    public function update(int $id, array $data): bool
    {
        $kbm = $this->find($id);
        if (! $kbm) {
            return false;
        }

        return $kbm->update([
            'nama' => $data['nama'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
        ]);
    }

    /**
     * Hapus data KBM.
     */
    public function delete(int $id): bool
    {
        $kbm = $this->find($id);
        if (! $kbm) {
            return false;
        }

        return (bool) $kbm->delete();
    }
}
