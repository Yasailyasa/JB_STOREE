<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Detail_Penjualan extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            // Admin melihat semua detail penjualan
            $detailPenjualans = DetailPenjualan::with(['penjualanOrder.user', 'produk'])
                ->latest()
                ->paginate(15);
        } else {
            // User melihat detail penjualan dari order sendiri
            $detailPenjualans = DetailPenjualan::with(['penjualanOrder.user', 'produk'])
                ->whereHas('penjualanOrder', function($query) {
                    $query->where('user_id', Auth::id());
                })
                ->latest()
                ->paginate(15);
        }

        return view('detail-penjualan.index', compact('detailPenjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Detail penjualan dibuat otomatis saat order dibuat
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Detail penjualan dibuat otomatis saat order dibuat
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detailPenjualan = DetailPenjualan::with(['penjualanOrder.user', 'produk'])->findOrFail($id);

        // Cek akses: admin bisa lihat semua, user hanya detail dari order sendiri
        if (Auth::user()->role !== 'admin' && $detailPenjualan->penjualanOrder->user_id !== Auth::id()) {
            abort(403);
        }

        return view('detail-penjualan.show', compact('detailPenjualan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Detail penjualan tidak bisa diedit langsung
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Detail penjualan tidak bisa diupdate langsung
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Detail penjualan dihapus otomatis saat order dihapus
        abort(404);
    }
}
