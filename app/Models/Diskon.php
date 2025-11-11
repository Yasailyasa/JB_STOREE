<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diskon extends Model
{
    protected $fillable = [
        'nama_diskon',
        'deskripsi',
        'persentase_diskon',
        'nilai_diskon',
        'tanggal_mulai',
        'tanggal_berakhir',
        'is_active',
        'produk_id'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date',
        'is_active' => 'boolean',
        'persentase_diskon' => 'decimal:2',
        'nilai_diskon' => 'decimal:2'
    ];

    /**
     * Relasi dengan model Produk (opsional, jika diskon spesifik produk)
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    /**
     * Scope untuk diskon yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('tanggal_mulai', '<=', now())
                    ->where('tanggal_berakhir', '>=', now());
    }

    /**
     * Scope untuk diskon umum (tidak spesifik produk)
     */
    public function scopeGeneral($query)
    {
        return $query->whereNull('produk_id');
    }

    /**
     * Scope untuk diskon spesifik produk
     */
    public function scopeProductSpecific($query)
    {
        return $query->whereNotNull('produk_id');
    }
}
