<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder untuk membuat data admin default
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds - membuat admin default untuk testing
     */
    public function run(): void
    {
        // Insert admin default dengan email admin@gmail.com dan password 123
        DB::table('admins')->insert([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123'), // Password di-hash menggunakan bcrypt
        ]);
    }
}
