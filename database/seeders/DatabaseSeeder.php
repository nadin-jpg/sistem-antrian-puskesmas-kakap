<?php

namespace Database\Seeders;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['A' => 'Poli Umum', 'B' => 'Poli Gigi', 'C' => 'Poli KIA', 'D' => 'Poli Lansia'] as $kode => $nama) {
            Poli::firstOrCreate(['kode' => $kode], ['nama' => $nama]);
        }

        if ($password = env('ADMIN_PASSWORD')) {
            User::updateOrCreate(
                ['email' => 'adminantrian@gmail.com'],
                ['name' => 'Admin', 'password' => $password]
            );
        }
    }
}