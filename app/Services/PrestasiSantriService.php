<?php

namespace App\Services;

use App\Enums\AuditAction;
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
            ->when(! empty($filters['kelas_id']), function ($query) use ($filters) {
                $kelasId = $filters['kelas_id'];
                $query->whereHas('santri', function ($sq) use ($kelasId) {
                    $sq->filterKelasKmi($kelasId);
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
            $filename = 'prestasi-'.Str::slug($data['prestasi'] ?? 'dokumen').'-'.time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'prestasi', null, $filename, 'local');
        }

        $prestasi = PrestasiSantri::create($data);
        $prestasi->loadMissing('santri');

        auditLog(
            $prestasi,
            AuditAction::CREATE,
            'Menambah data prestasi santri',
            [
                'module' => 'prestasi_create',
                'santri_nama' => $prestasi->santri?->nama,
                'prestasi' => $prestasi->prestasi,
                'tanggal' => $prestasi->tanggal?->format('Y-m-d') ?? $prestasi->tanggal,
            ]
        );

        return $prestasi;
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
            $filename = 'prestasi-'.Str::slug($data['prestasi'] ?? 'dokumen').'-'.time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'prestasi', $prestasi->dokumen_file, $filename, 'local');
        }

        $updated = $prestasi->update($data);

        if ($updated) {
            $prestasi->loadMissing('santri');
            auditLog(
                $prestasi,
                AuditAction::UPDATE,
                'Mengubah data prestasi santri',
                [
                    'module' => 'prestasi_update',
                    'santri_nama' => $prestasi->santri?->nama,
                    'prestasi' => $prestasi->prestasi,
                    'tanggal' => $prestasi->tanggal?->format('Y-m-d') ?? $prestasi->tanggal,
                ]
            );
        }

        return $updated;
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

        $santriNama = $prestasi->santri?->nama;
        $namaPrestasi = $prestasi->prestasi;
        $deleted = (bool) $prestasi->delete();

        if ($deleted) {
            auditLog(
                $prestasi,
                AuditAction::DELETE,
                'Menghapus data prestasi santri',
                [
                    'module' => 'prestasi_delete',
                    'santri_nama' => $santriNama,
                    'prestasi' => $namaPrestasi,
                ]
            );
        }

        return $deleted;
    }
}
