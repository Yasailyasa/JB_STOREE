<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenjualan extends Model
{
    protected $fillable = [
        'penjualan_order_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'diskon',
        'subtotal',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'diskon' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relasi dengan Penjualan Order
    public function penjualanOrder(): BelongsTo
    {
        return $this->belongsTo(PenjualanOrder::class);
    }

    // Relasi dengan Produk
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
