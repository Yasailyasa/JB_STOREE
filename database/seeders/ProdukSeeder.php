<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder untuk membuat data produk default
class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds - membuat produk default untuk testing
     */
    public function run(): void
    {
        // Insert produk default
        DB::table('produks')->insert([
            [
                'nama_produk' => 'Game Console PS5',
                'keterangan' => 'PlayStation 5 terbaru dengan performa tinggi untuk gaming terbaik. Dukung 4K gaming dan ray tracing.',
                'harga' => 8500000.00,
                'harga_jual' => 8500000.00,
                'stok' => 10,
                'stok_awal' => 10,
                'diskon' => 0,
                'jenis_produk' => 'Console',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Nintendo Switch OLED',
                'keterangan' => 'Konsol hybrid Nintendo Switch dengan layar OLED yang lebih cerah dan baterai tahan lama.',
                'harga' => 4500000.00,
                'harga_jual' => 4500000.00,
                'stok' => 15,
                'stok_awal' => 15,
                'diskon' => 0,
                'jenis_produk' => 'Console',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Xbox Series X',
                'keterangan' => 'Xbox Series X dengan power terkuat untuk gaming 4K yang luar biasa.',
                'harga' => 7800000.00,
                'harga_jual' => 7800000.00,
                'stok' => 8,
                'stok_awal' => 8,
                'diskon' => 0,
                'jenis_produk' => 'Console',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Gaming Headset RGB',
                'keterangan' => 'Headset gaming dengan lampu RGB, surround sound 7.1, dan microphone noise-cancelling.',
                'harga' => 750000.00,
                'harga_jual' => 750000.00,
                'stok' => 25,
                'stok_awal' => 25,
                'diskon' => 0,
                'jenis_produk' => 'Accessory',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_produk' => 'Mechanical Keyboard',
                'keterangan' => 'Keyboard mekanik dengan switch blue untuk gaming dan typing yang responsif.',
                'harga' => 1200000.00,
                'harga_jual' => 1200000.00,
                'stok' => 20,
                'stok_awal' => 20,
                'diskon' => 0,
                'jenis_produk' => 'Accessory',
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
