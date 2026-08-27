<?php

namespace App\Services;

use App\Models\PelanggaranGuru;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PelanggaranGuruService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Ambil data pelanggaran guru dengan filter dan pagination.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return PelanggaranGuru::query()
            ->with(['guru', 'creator'])
            ->when(! empty($filters['search']), function ($query) use ($filters) {
                $term = $filters['search'];
                $query->where(function ($q) use ($term) {
                    $q->where('pelanggaran', 'like', "%{$term}%")
                        ->orWhere('keterangan', 'like', "%{$term}%")
                        ->orWhereHas('guru', function ($sq) use ($term) {
                            $sq->where('nama', 'like', "%{$term}%")
                                ->orWhere('nip', 'like', "%{$term}%");
                        });
                });
            })
            ->when(! empty($filters['bagian']), function ($query) use ($filters) {
                $query->whereHas('guru', function ($sq) use ($filters) {
                    $sq->where('bagian', $filters['bagian']);
                });
            })
            ->latest('tanggal')
            ->latest('id')
            ->paginate($perPage);
    }

    /**
     * Cari Pelanggaran Guru berdasarkan ID.
     */
    public function find(int $id): ?PelanggaranGuru
    {
        return PelanggaranGuru::with(['guru', 'creator', 'updater'])->find($id);
    }

    /**
     * Simpan data Pelanggaran Guru baru.
     */
    public function create(array $data, $dokumenFile = null): PelanggaranGuru
    {
        if ($dokumenFile) {
            $filename = 'pelanggaran-guru-' . Str::slug($data['pelanggaran'] ?? 'dokumen') . '-' . time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'pelanggaran-guru', null, $filename, 'local');
        }

        $pelanggaran = PelanggaranGuru::create($data);
        $pelanggaran->loadMissing('guru');

        auditLog(
            $pelanggaran,
            \App\Enums\AuditAction::CREATE,
            "Menambah data pelanggaran guru",
            [
                'module' => 'pelanggaran_guru_create',
                'guru_nama' => $pelanggaran->guru?->nama,
                'pelanggaran' => $pelanggaran->pelanggaran,
                'tanggal' => $pelanggaran->tanggal?->format('Y-m-d') ?? $pelanggaran->tanggal,
            ]
        );

        return $pelanggaran;
    }

    /**
     * Update data Pelanggaran Guru.
     */
    public function update(int $id, array $data, $dokumenFile = null): bool
    {
        $pelanggaran = $this->find($id);
        if (! $pelanggaran) {
            return false;
        }

        if ($dokumenFile) {
            $filename = 'pelanggaran-guru-' . Str::slug($data['pelanggaran'] ?? 'dokumen') . '-' . time();
            $data['dokumen_file'] = $this->fileUploadService->upload($dokumenFile, 'pelanggaran-guru', $pelanggaran->dokumen_file, $filename, 'local');
        }

        $updated = $pelanggaran->update($data);

        if ($updated) {
            $pelanggaran->loadMissing('guru');
            auditLog(
                $pelanggaran,
                \App\Enums\AuditAction::UPDATE,
                "Mengubah data pelanggaran guru",
                [
                    'module' => 'pelanggaran_guru_update',
                    'guru_nama' => $pelanggaran->guru?->nama,
                    'pelanggaran' => $pelanggaran->pelanggaran,
                    'tanggal' => $pelanggaran->tanggal?->format('Y-m-d') ?? $pelanggaran->tanggal,
                ]
            );
        }

        return $updated;
    }

    /**
     * Hapus data Pelanggaran Guru beserta file dokumen jika ada.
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

        $guruNama = $pelanggaran->guru?->nama;
        $namaPelanggaran = $pelanggaran->pelanggaran;
        $deleted = (bool) $pelanggaran->delete();

        if ($deleted) {
            auditLog(
                $pelanggaran,
                \App\Enums\AuditAction::DELETE,
                "Menghapus data pelanggaran guru",
                [
                    'module' => 'pelanggaran_guru_delete',
                    'guru_nama' => $guruNama,
                    'pelanggaran' => $namaPelanggaran,
                ]
            );
        }

        return $deleted;
    }
}
