<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model untuk tabel produks - menangani data produk
class Produk extends Model
{
    /**
     * Atribut yang bisa diisi massal (fillable) - untuk keamanan
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_produk',
        'keterangan',
        'harga',
        'harga_jual',
        'diskon',
        'jenis_produk',
        'stok',
        'stok_awal',
        'gambar',
    ];

    /**
     * Casting atribut - mengubah tipe data otomatis
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'diskon' => 'decimal:2',
            'stok' => 'integer',
            'stok_awal' => 'integer',
        ];
    }

    // Relasi dengan Detail Penjualan
    public function detailPenjualans()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
