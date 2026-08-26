<?php

namespace App\Services;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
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
            ->with('user')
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
        return Guru::with('user')->find($id);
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
        if (array_key_exists('nip', $data) && trim((string) $data['nip']) === '') {
            $data['nip'] = null;
        }

        if (!empty($data['nip']) && Guru::where('nip', $data['nip'])->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'form.nip' => 'NIP sudah terdaftar.',
            ]);
        }

        $email = null;
        if (empty($data['user_id'])) {
            $email = !empty($data['email']) ? trim($data['email']) : null;
            if (!$email) {
                $baseEmail = !empty($data['nip']) ? $data['nip'] : Str::slug($data['nama']);
                $email = $baseEmail . '@siakad.id';
            }

            if (User::where('email', $email)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'form.email' => 'Email sudah terdaftar.',
                ]);
            }
        }

        return DB::transaction(function () use ($data, $foto, $email) {
            if (empty($data['user_id'])) {
                $password = !empty($data['password'])
                    ? $data['password']
                    : (!empty($data['tanggal_lahir']) ? \Illuminate\Support\Carbon::parse($data['tanggal_lahir'])->format('dmY') : '2wsx1qaz');

                $user = User::create([
                    'name' => $data['nama'],
                    'email' => $email,
                    'password' => $password,
                    'role' => User::ROLE_GURU,
                    'email_verified_at' => now(),
                ]);

                $data['user_id'] = $user->id;
            }

            if ($foto) {
                $filename = Str::slug($data['nama']) . '-' . time();
                $data['foto'] = $this->fileUploadService->upload($foto, 'gurus', null, $filename);
            }

            unset($data['email']);
            unset($data['password']);

            return Guru::create($data);
        });
    }

    public function update(int $id, array $data, $foto = null): Guru
    {
        $guru = Guru::findOrFail($id);

        if (array_key_exists('nip', $data) && trim((string) $data['nip']) === '') {
            $data['nip'] = null;
        }

        if (!empty($data['nip']) && $data['nip'] !== $guru->nip && Guru::where('nip', $data['nip'])->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'form.nip' => 'NIP sudah terdaftar.',
            ]);
        }

        $email = !empty($data['email']) ? trim($data['email']) : null;
        if ($email && $guru->user && $email !== $guru->user->email && User::where('email', $email)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'form.email' => 'Email sudah terdaftar.',
            ]);
        }

        return DB::transaction(function () use ($guru, $data, $foto, $email) {
            if ($foto) {
                $filename = Str::slug($data['nama']) . '-' . time();
                $data['foto'] = $this->fileUploadService->upload($foto, 'gurus', $guru->foto, $filename);
            }

            $guru->update($data);

            if ($guru->user) {
                $userUpdates = [];
                if (!empty($data['nama'])) {
                    $userUpdates['name'] = $data['nama'];
                }
                if ($email && $email !== $guru->user->email) {
                    $userUpdates['email'] = $email;
                }
                if (!empty($userUpdates)) {
                    $guru->user->update($userUpdates);
                }
            }

            return $guru;
        });
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $guru = Guru::findOrFail($id);

            if ($guru->foto) {
                $this->fileUploadService->delete($guru->foto);
            }

            $user = $guru->user;
            $guru->delete();

            if ($user) {
                $user->delete();
            }
        });
    }
}