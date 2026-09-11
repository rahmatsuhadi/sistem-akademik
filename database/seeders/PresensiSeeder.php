<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\User;
use App\Services\PresensiService;
use Illuminate\Database\Seeder;

class PresensiSeeder extends Seeder
{
    public function run(): void
    {
        $presensiService = app(PresensiService::class);
        $admin = User::where('role', 'admin')->first();
        $userId = $admin?->id ?? 1;

        $jadwal = Jadwal::with('kelases')->first();
        if (! $jadwal) {
            return;
        }

        $santris = $presensiService->getSantriForJadwal($jadwal->id);
        if ($santris->isEmpty()) {
            return;
        }

        $tanggal = now()->format('Y-m-d');
        $statuses = ['H', 'H', 'S', 'I', 'H'];
        $presensiData = [];

        foreach ($santris as $index => $santri) {
            $presensiData[$santri->id] = $statuses[$index % count($statuses)];
        }

        $presensiService->saveBatch(
            $jadwal->id,
            $tanggal,
            $jadwal->guru_id,
            $presensiData,
            $userId
        );
    }
}
