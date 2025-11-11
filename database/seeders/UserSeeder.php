<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder untuk membuat data user default
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds - membuat user default untuk testing
     */
    public function run(): void
    {
        // Insert user default dengan email yasa@gmail.com dan password 123
        DB::table('users')->insert([
            'name' => 'yasa',
            'email' => 'yasa@gmail.com',
            'password' => bcrypt('123'), // Password di-hash menggunakan bcrypt
            'role' => 'user',
        ]);

        // Insert admin default dengan email admin@gmail.com dan password 123
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123'), // Password di-hash menggunakan bcrypt
            'role' => 'admin',
        ]);
    }
}

