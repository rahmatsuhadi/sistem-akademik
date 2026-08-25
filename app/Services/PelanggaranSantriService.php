<?php

namespace App\Services;

use App\Models\PelanggaranSantri;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PelanggaranSantriService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Ambil data pelanggaran santri dengan filter dan pagination.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return PelanggaranSantri::query()
            ->with(['santri', 'creator'])
            ->when(! empty($filters['search']), function ($query) use ($filters) {
                $term = $filters['search'];
                $query->where(function ($q) use ($term) {
                    $q->where('pelanggaran', 'like', "%{$term}%")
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
     * Cari Pelanggaran Santri berdasarkan ID.
     */
    public function find(int $id): ?PelanggaranSantri
    {
        return PelanggaranSantri::with(['santri', 'creator', 'updater'])->find($id);
    }

    /**
     * Simpan data Pelanggaran Santri baru.
     */
    public function create(array $data, $dokumenFile = null): PelanggaranSantri
    {
        if ($dokumenFile) {
            $filename = 'pelanggaran-santri-' . Str::slug($data['pelanggaran'] ?? 'dokumen') . '-' . time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'pelanggaran-santri', null, $filename, 'local');
        }

        return PelanggaranSantri::create($data);
    }

    /**
     * Update data Pelanggaran Santri.
     */
    public function update(int $id, array $data, $dokumenFile = null): bool
    {
        $pelanggaran = $this->find($id);
        if (! $pelanggaran) {
            return false;
        }

        if ($dokumenFile) {
            $filename = 'pelanggaran-santri-' . Str::slug($data['pelanggaran'] ?? 'dokumen') . '-' . time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'pelanggaran-santri', $pelanggaran->dokumen_file, $filename, 'local');
        }

        return $pelanggaran->update($data);
    }

    /**
     * Hapus data Pelanggaran Santri beserta file dokumen jika ada.
     */
    public function delete(int $id): bool
    {
        $pelanggaran = $this->find($id);
        if (! $pelanggaran) {
            return false;
        }

        if ($pelanggaran->dokumen_file) {
            if (! $this->fileUploadService->delete($pelanggaran->dokumen_file, 'local')) {
                $this->fileUploadService->delete($pelanggaran->dokumen_file, 'public');
            }
        }

        return (bool) $pelanggaran->delete();
    }
}
