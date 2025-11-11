<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenjualanOrder extends Model
{
    protected $fillable = [
        'user_id',
        'no_order',
        'total_harga',
        'status',
        'catatan',
        'tanggal_order',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'tanggal_order' => 'datetime',
    ];

    // Relasi dengan User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Detail Penjualan
    public function detailPenjualans(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}
