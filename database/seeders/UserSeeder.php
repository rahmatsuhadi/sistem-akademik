<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@local.test',
            'password' => Hash::make('2wsx1qaz'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Ustadz Demo',
            'email' => 'guru@local.test',
            'password' => Hash::make('2wsx1qaz'),
            'role' => 'guru',
            'email_verified_at' => now(),
        ]);
    }
}
