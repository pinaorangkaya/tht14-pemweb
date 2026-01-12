<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void {
        \App\Models\Category::create(['name' => 'IT & Jaringan']);
        \App\Models\Category::create(['name' => 'Kebersihan']);
        \App\Models\Category::create(['name' => 'Fasilitas Kelas']);

        // Buat 1 user admin contoh
        \App\Models\User::create([
            'name' => 'Admin Pak Lapor',
            'email' => 'admin@kampus.com',
            'password' => bcrypt('password'),
            'is_admin' => 1
    ]);
}
}
