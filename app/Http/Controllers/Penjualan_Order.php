<?php

namespace App\Http\Controllers;

use App\Models\PenjualanOrder;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Penjualan_Order extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            // Admin melihat semua order
            $penjualanOrders = PenjualanOrder::with('user')->latest()->paginate(10);
        } else {
            // User melihat order sendiri
            $penjualanOrders = PenjualanOrder::where('user_id', Auth::id())
                ->with('user')
                ->latest()
                ->paginate(10);
        }

        return view('penjualan-order.index', compact('penjualanOrders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->get();
        return view('penjualan-order.create', compact('produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|array',
            'produk_id.*' => 'required|exists:produks,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request) {
            // Generate nomor order yang unik
            do {
                $noOrder = 'ORD-' . date('Ymd') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (PenjualanOrder::where('no_order', $noOrder)->exists());

            $totalHarga = 0;
            $detailData = [];

            foreach ($request->produk_id as $index => $produkId) {
                $produk = Produk::findOrFail($produkId);
                $jumlah = $request->jumlah[$index];

                // Cek stok
                if ($produk->stok < $jumlah) {
                    throw new \Exception("Stok produk {$produk->nama_produk} tidak mencukupi");
                }

                $hargaSatuan = $produk->harga_jual ?? $produk->harga;
                $diskonProduk = $produk->diskon ?? 0;
                $hargaSetelahDiskon = $hargaSatuan * (1 - ($diskonProduk / 100));
                $subtotal = $hargaSetelahDiskon * $jumlah;
                $totalHarga += $subtotal;

                $detailData[] = [
                    'produk_id' => $produkId,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSetelahDiskon,
                    'diskon' => $diskonProduk,
                    'subtotal' => $subtotal,
                ];
            }

            // Buat order
            $order = PenjualanOrder::create([
                'user_id' => Auth::id(),
                'no_order' => $noOrder,
                'total_harga' => $totalHarga,
                'status' => 'pending',
                'catatan' => $request->catatan,
                'tanggal_order' => now(),
            ]);

            // Buat detail order
            foreach ($detailData as $detail) {
                $detail['penjualan_order_id'] = $order->id;
                DetailPenjualan::create($detail);

                // Update stok produk
                $produk = Produk::find($detail['produk_id']);
                $produk->decrement('stok', $detail['jumlah']);
            }
        });

        return redirect()->route('penjualan-order.index')
            ->with('success', 'Order berhasil dibuat dan menunggu konfirmasi admin!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penjualanOrder = PenjualanOrder::with(['user', 'detailPenjualans.produk'])->findOrFail($id);

        // Cek akses: admin bisa lihat semua, user hanya order sendiri
        if (Auth::user()->role !== 'admin' && $penjualanOrder->user_id !== Auth::id()) {
            abort(403);
        }

        return view('penjualan-order.show', compact('penjualanOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Hanya admin yang bisa edit status
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $penjualanOrder = PenjualanOrder::findOrFail($id);
        return view('penjualan-order.edit', compact('penjualanOrder'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $penjualanOrder = PenjualanOrder::findOrFail($id);
        $penjualanOrder->update([
            'status' => $request->status,
        ]);

        return redirect()->route('penjualan-order.index')
            ->with('success', 'Status order berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $penjualanOrder = PenjualanOrder::findOrFail($id);

        // Kembalikan stok jika order dibatalkan
        if ($penjualanOrder->status !== 'cancelled') {
            foreach ($penjualanOrder->detailPenjualans as $detail) {
                $detail->produk->increment('stok', $detail->jumlah);
            }
        }

        $penjualanOrder->delete();

        return redirect()->route('penjualan-order.index')
            ->with('success', 'Order berhasil dihapus!');
    }
}
