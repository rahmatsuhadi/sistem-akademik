<?php

namespace App\Services;

use App\Models\PrestasiSantri;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PrestasiSantriService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Ambil data prestasi santri dengan filter dan pagination.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return PrestasiSantri::query()
            ->with('santri')
            ->when(! empty($filters['search']), function ($query) use ($filters) {
                $term = $filters['search'];
                $query->where(function ($q) use ($term) {
                    $q->where('prestasi', 'like', "%{$term}%")
                        ->orWhere('keterangan', 'like', "%{$term}%")
                        ->orWhereHas('santri', function ($sq) use ($term) {
                            $sq->where('nama', 'like', "%{$term}%")
                                ->orWhere('nis', 'like', "%{$term}%");
                        });
                });
            })
            ->when(! empty($filters['kelas_kmi']), function ($query) use ($filters) {
                $query->whereHas('santri', function ($sq) use ($filters) {
                    $sq->where('kelas_kmi', $filters['kelas_kmi']);
                });
            })
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage);
    }

    /**
     * Cari Prestasi Santri berdasarkan ID.
     */
    public function find(int $id): ?PrestasiSantri
    {
        return PrestasiSantri::with('santri')->find($id);
    }

    /**
     * Simpan data Prestasi Santri baru.
     */
    public function create(array $data, $dokumenFile = null): PrestasiSantri
    {
        if ($dokumenFile) {
            $filename = 'prestasi-' . Str::slug($data['prestasi'] ?? 'dokumen') . '-' . time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'prestasi', null, $filename, 'local');
        }

        return PrestasiSantri::create($data);
    }

    /**
     * Update data Prestasi Santri.
     */
    public function update(int $id, array $data, $dokumenFile = null): bool
    {
        $prestasi = $this->find($id);
        if (! $prestasi) {
            return false;
        }

        if ($dokumenFile) {
            $filename = 'prestasi-' . Str::slug($data['prestasi'] ?? 'dokumen') . '-' . time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'prestasi', $prestasi->dokumen_file, $filename, 'local');
        }

        return $prestasi->update($data);
    }

    /**
     * Hapus data Prestasi Santri beserta file dokumen jika ada.
     */
    public function delete(int $id): bool
    {
        $prestasi = $this->find($id);
        if (! $prestasi) {
            return false;
        }

        if ($prestasi->dokumen_file) {
            if (! $this->fileUploadService->delete($prestasi->dokumen_file, 'local')) {
                $this->fileUploadService->delete($prestasi->dokumen_file, 'public');
            }
        }

        return (bool) $prestasi->delete();
    }
}
