<?php

namespace App\Services;

use App\Models\Santri;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class SantriService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    public static function kelasKmi(): array
    {
        return ['1', '2', '3', '4', '5', '6'];
    }

    public static function kelasUmum(): array
    {
        return ['7', '8', '9', '10', '11', '12', 'Kuliah'];
    }

    public static function satuanPendidikan(): array
    {
        return ['SPM Wustho', 'SPM Ulya', 'PKBM Armada', 'PKBM Rawa Cinde', 'MA Cokroaminoto'];
    }

    /**
     * Ambil data santri.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $kelasId = !empty($filters['kelas_id']) ? (int) $filters['kelas_id'] : null;

        return Santri::query()
            ->with('kelas')
            ->search($filters['search'] ?? null)
            ->filterKelasKmi($kelasId)
            ->filterKelasUmum($filters['kelas_umum'] ?? null)
            ->filterSatuanPendidikan($filters['satuan_pendidikan'] ?? null)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Cari Santri berdasarkan ID.
     */
    public function find(int $id): ?Santri
    {
        return Santri::with('kelas')->find($id);
    }

    /**
     * Simpan data Siswa
     */
    public function create(array $data, $foto = null): Santri
    {
        if ($foto) {
            $filename = Str::slug($data['nama']) . '-' . time();
            $data['foto'] = $this->fileUploadService->upload($foto, 'santris', null, $filename);
        }

        return Santri::create($data);
    }

    /**
     * Update data Siswa
     */
    public function update(int $id, array $data, $foto = null): bool
    {
        $santri = $this->find($id);
        if (! $santri) {
            return false;
        }

        if ($foto) {
            $filename = Str::slug($data['nama']) . '-' . time();
            $data['foto'] = $this->fileUploadService->upload($foto, 'santris', $santri->foto, $filename);
        }

        return $santri->update($data);
    }

    /**
     * Hapus Santri.
     */
    public function delete(int $id): bool
    {
        $santri = $this->find($id);
        if (! $santri) {
            return false;
        }

        if ($santri->foto) {
            $this->fileUploadService->delete($santri->foto);
        }

        return (bool) $santri->delete();
    }
}