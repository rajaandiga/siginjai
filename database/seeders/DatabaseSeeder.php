<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun admin default
        // PENTING: ganti password setelah deploy!
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@siginjai.id')],
            [
                'name'     => 'Administrator',
                'email'    => env('ADMIN_EMAIL', 'admin@siginjai.id'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
                'role'     => 'admin',
            ]
        );

        $this->command->info('✅ Admin berhasil dibuat: ' . env('ADMIN_EMAIL', 'admin@siginjai.id'));
    }
}
