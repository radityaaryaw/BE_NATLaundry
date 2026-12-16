<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal. GANTI password lewat ADMIN_PASSWORD di .env sebelum dipakai sungguhan.
        Pengguna::updateOrCreate(
            ['username' => env('ADMIN_USERNAME', 'admin')],
            [
                'nama_pengguna' => 'Administrator',
                'no_telpon' => '-',
                'alamat' => '-',
                'password' => env('ADMIN_PASSWORD', 'admin12345'),
                'role' => Pengguna::ROLE_ADMIN,
            ]
        );
    }
}
