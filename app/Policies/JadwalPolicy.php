<?php

namespace App\Policies;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\User;

class JadwalPolicy
{
    /**
     * Tentukan apakah user berhak melakukan input/edit presensi untuk jadwal ini.
     */
    public function absen(User $user, Jadwal $jadwal): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru()) {
            $guru = Guru::where('user_id', $user->id)->first();
            if (! $guru) {
                return false;
            }

            if ($jadwal->guru_id === $guru->id) {
                return true;
            }

            // Check if guru is wali kelas
            $waliKelasIds = $jadwal->kelases->pluck('kelas.wali_kelas_id')->filter()->toArray();

            return in_array($guru->id, $waliKelasIds, true);
        }

        return false;
    }
}
