<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Notifications\DiscountNotification;

class DiskonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $diskon1 = \App\Models\Diskon::create([
            'nama_diskon' => 'Diskon Hari Raya',
            'deskripsi' => 'Diskon spesial untuk hari raya dengan potongan 20%',
            'persentase_diskon' => 20.00,
            'nilai_diskon' => null,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_berakhir' => now()->addDays(30)->toDateString(),
            'is_active' => true,
            'produk_id' => null, // diskon umum
        ]);

        $diskon2 = \App\Models\Diskon::create([
            'nama_diskon' => 'Diskon Produk Elektronik',
            'deskripsi' => 'Diskon khusus untuk produk elektronik sebesar 15%',
            'persentase_diskon' => 15.00,
            'nilai_diskon' => null,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_berakhir' => now()->addDays(60)->toDateString(),
            'is_active' => true,
            'produk_id' => null, // diskon umum untuk kategori
        ]);

        $diskon3 = \App\Models\Diskon::create([
            'nama_diskon' => 'Diskon Flash Sale',
            'deskripsi' => 'Diskon kilat dengan potongan Rp 50.000',
            'persentase_diskon' => null,
            'nilai_diskon' => 50000.00,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_berakhir' => now()->addDays(7)->toDateString(),
            'is_active' => true,
            'produk_id' => null, // diskon umum
        ]);

        // Kirim notifikasi ke semua user
        $users = User::all();
        foreach ($users as $user) {
            $user->notify(new DiscountNotification($diskon1));
            $user->notify(new DiscountNotification($diskon2));
            $user->notify(new DiscountNotification($diskon3));
        }
    }
}
