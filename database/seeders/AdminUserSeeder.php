<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrCreate biar nggak error duplicate kalau dijalanin lagi
        User::updateOrCreate(
            ['nik' => '000'], // Kunci utamanya NIK buat Login
            [
                'name' => 'Super Admin BBQSHE',
                'email' => 'admin@bbqshe.com', // WAJIB DIISI biar database nggak error
                'password' => Hash::make('admin123'),
                'points' => 999,
                'role' => 'admin',
                'anonymous_code' => 'ADMIN-SECRET', // Isi aja bebas buat formalitas
            ]
        );
    }
}