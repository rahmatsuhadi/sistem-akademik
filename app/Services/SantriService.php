<?php

namespace App\Services;

use App\Models\AnggotaKelas;
use App\Models\Santri;
use App\Models\TahunAjaran;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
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
        $kelasId = ! empty($filters['kelas_id']) ? (int) $filters['kelas_id'] : null;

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
     * Simpan data Siswa beserta penempatan rombel awal di periode aktif.
     */
    public function create(array $data, $foto = null): Santri
    {
        return DB::transaction(function () use ($data, $foto) {
            if ($foto) {
                $filename = Str::slug($data['nama']).'-'.time();
                $data['foto'] = $this->fileUploadService->upload($foto, 'santris', null, $filename);
            }

            $santri = Santri::create($data);

            if (! empty($santri->kelas_id)) {
                $activeTa = TahunAjaran::query()->active()->first();
                if ($activeTa) {
                    AnggotaKelas::create([
                        'santri_id' => $santri->id,
                        'kelas_id' => $santri->kelas_id,
                        'tahun_ajaran_id' => $activeTa->id,
                        'status' => 'aktif',
                        'tanggal_mulai' => $activeTa->tanggal_mulai ? $activeTa->tanggal_mulai->toDateString() : now()->toDateString(),
                        'alasan' => 'Penempatan awal santri baru',
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]);
                }
            }

            return $santri;
        });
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

        // Lindungi kelas_id agar tidak diubah langsung lewat profil tanpa mutasi tercatat
        unset($data['kelas_id']);

        if ($foto) {
            $filename = Str::slug($data['nama']).'-'.time();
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

    /**
     * Menghitung jumlah seluruh santri aktif dalam sistem.
     */
    public function getTotalActiveCount(): int
    {
        return Santri::count();
    }

    /**
     * Ambil statistik data santri.
     */
    public function getStats(): array
    {
        $totalSantri = Santri::count();
        $santriLengkap = $totalSantri > 0
            ? Santri::whereNotNull('nis')
                ->whereNotNull('nama_orang_tua')
                ->whereNotNull('nomor_telepon')
                ->count()
            : 0;

        $persentaseLengkap = $totalSantri > 0 ? (int) round(($santriLengkap / $totalSantri) * 100) : 0;

        return [
            'totalSantri' => $totalSantri,
            'santriLengkap' => $santriLengkap,
            'persentaseLengkap' => $persentaseLengkap,
        ];
    }

    /**
     * Ambil riwayat penempatan kelas santri.
     */
    public function getRiwayatKelas(int $santriId): Collection
    {
        return AnggotaKelas::query()
            ->where('santri_id', $santriId)
            ->with(['kelas.waliKelas', 'tahunAjaran'])
            ->orderByDesc('tanggal_mulai')
            ->get();
    }
}
