<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Seeder utama untuk database aplikasi
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database - menjalankan semua seeder
     */
    public function run(): void
    {
        // Uncomment jika ingin menggunakan factory untuk membuat 10 user dummy
        // User::factory(10)->create();

        // Menjalankan UserSeeder untuk membuat user dan admin default
        $this->call(UserSeeder::class);

        // Menjalankan ProdukSeeder untuk membuat produk default
        $this->call(ProdukSeeder::class);

        // Menjalankan DiskonSeeder untuk membuat diskon default
        $this->call(DiskonSeeder::class);
    }
}
