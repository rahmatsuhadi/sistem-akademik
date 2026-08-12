<?php

namespace App\Services;

use App\Models\Guru;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class GuruService
{
    protected FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Catalog nilai dari PRD (FR-17, FR-18, FR-21).
     */
    public static function statusKepegawaian(): array
    {
        return ['Pengabdian', 'Kontrak', 'Tetap'];
    }

    public static function statusPernikahan(): array
    {
        return ['Lajang', 'Menikah', 'Duda', 'Janda'];
    }

    public static function bagian(): array
    {
        return ['KMI', 'Riayah', 'TU', 'IT', 'Sekretaris', 'Teknik', 'Unit Usaha', 'Multimedia'];
    }

    /**
     * Ambil data guru dari database.
     */
    public function all(array $filters = [])
    {
        return Guru::query()
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $query->where(function($q) use ($filters) {
                    $q->where('nama', 'like', '%' . $filters['search'] . '%')
                      ->orWhere('nip', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when(!empty($filters['bagian']), fn ($q) => $q->where('bagian', $filters['bagian']))
            ->when(!empty($filters['status_kepegawaian']), fn ($q) => $q->where('status_kepegawaian', $filters['status_kepegawaian']))
            ->latest()
            ->paginate(10);
    }

    public function find(int $id): ?Guru
    {
        return Guru::find($id);
    }

    /**
     * Ambil daftar guru untuk dijadikan opsi dropdown (id + nama), diurutkan abjad.
     */
    public function listForSelect(): array
    {
        return Guru::query()->orderBy('nama')->pluck('nama', 'id')->toArray();
    }

    public function create(array $data, $foto = null): Guru
    {
        if ($foto) {
            $filename = Str::slug($data['nama']) . '-' . time();
            $data['foto'] = $this->fileUploadService->upload($foto, 'gurus', null, $filename);
        }

        return Guru::create($data);
    }

    public function update(int $id, array $data, $foto = null): Guru
    {
        $guru = Guru::findOrFail($id);

        if ($foto) {
            $filename = Str::slug($data['nama']) . '-' . time();
            $data['foto'] = $this->fileUploadService->upload($foto, 'gurus', $guru->foto, $filename);
        }

        $guru->update($data);

        return $guru;
    }

    public function delete(int $id): void
    {
        $guru = Guru::findOrFail($id);
        
        if ($guru->foto) {
            $this->fileUploadService->delete($guru->foto);
        }
        
        $guru->delete();
    }
}