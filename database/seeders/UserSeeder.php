<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guru;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@local.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('2wsx1qaz'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $guruUser = User::firstOrCreate(
            ['email' => 'guru@local.test'],
            [
                'name' => 'Ustadz Demo',
                'password' => Hash::make('2wsx1qaz'),
                'role' => 'guru',
                'email_verified_at' => now(),
            ]
        );

        Guru::firstOrCreate(
            ['user_id' => $guruUser->id],
            [
                'nip' => '19900101202001',
                'nama' => 'Ustadz Demo',
                'tempat_lahir' => 'Surakarta',
                'tanggal_lahir' => '1990-01-01',
                'alamat' => 'Jl. Pesantren No. 1, Surakarta',
                'kontak' => '081234567890',
                'pendidikan' => 'S1 Pendidikan Agama Islam',
                'status_kepegawaian' => 'Tetap',
                'status_pernikahan' => 'Menikah',
                'bagian' => 'Pengajaran',
            ]
        );

        Guru::firstOrCreate(
            ['nip' => '19920202202102'],
            [
                'nama' => 'Ustadz Ahmad Fauzan',
                'tempat_lahir' => 'Yogyakarta',
                'tanggal_lahir' => '1992-02-02',
                'alamat' => 'Jl. Kaliurang KM 5, Yogyakarta',
                'kontak' => '081298765432',
                'pendidikan' => 'S1 Bahasa Arab',
                'status_kepegawaian' => 'Tetap',
                'status_pernikahan' => 'Menikah',
                'bagian' => 'Pengajaran',
            ]
        );
    }
}
