@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">📄 Detail Item Penjualan</h4>
                    <a href="{{ route('detail-penjualan.index') }}" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Detail Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-info">
                            <div class="card-body">
                                <h5 class="card-title">Informasi Order</h5>
                                <p><strong>No Order:</strong> {{ $detailPenjualan->penjualanOrder->no_order }}</p>
                                @if(Auth::user()->role === 'admin')
                                    <p><strong>Pelanggan:</strong> {{ $detailPenjualan->penjualanOrder->user->name }}</p>
                                    <p><strong>Email:</strong> {{ $detailPenjualan->penjualanOrder->user->email }}</p>
                                @endif
                                <p><strong>Tanggal Order:</strong> {{ $detailPenjualan->penjualanOrder->tanggal_order->format('d M Y H:i') }}</p>
                                <p><strong>Status Order:</strong>
                                    <span class="badge
                                        @if($detailPenjualan->penjualanOrder->status === 'pending') badge-warning
                                        @elseif($detailPenjualan->penjualanOrder->status === 'confirmed') badge-info
                                        @elseif($detailPenjualan->penjualanOrder->status === 'processing') badge-primary
                                        @elseif($detailPenjualan->penjualanOrder->status === 'shipped') badge-secondary
                                        @elseif($detailPenjualan->penjualanOrder->status === 'delivered') badge-success
                                        @else badge-danger
                                        @endif">
                                        {{ ucfirst($detailPenjualan->penjualanOrder->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-body">
                                <h5 class="card-title">Detail Produk</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        @if($detailPenjualan->produk->gambar)
                                            <img src="{{ asset('storage/' . $detailPenjualan->produk->gambar) }}" alt="{{ $detailPenjualan->produk->nama_produk }}" class="img-fluid rounded">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 100px;">
                                                <span class="text-muted">No Image</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <h6>{{ $detailPenjualan->produk->nama_produk }}</h6>
                                        <p class="mb-1"><strong>Jenis:</strong> {{ ucfirst($detailPenjualan->produk->jenis_produk ?? 'N/A') }}</p>
                                        <p class="mb-1"><strong>Jumlah:</strong> {{ $detailPenjualan->jumlah }}</p>
                                        <p class="mb-1"><strong>Harga Satuan:</strong> Rp {{ number_format($detailPenjualan->harga_satuan, 0, ',', '.') }}</p>
                                        <p class="mb-0"><strong>Subtotal:</strong> <span class="text-success font-weight-bold">Rp {{ number_format($detailPenjualan->subtotal, 0, ',', '.') }}</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('penjualan-order.show', $detailPenjualan->penjualan_order_id) }}" class="btn btn-primary">
                        <i class="mdi mdi-eye"></i> Lihat Order Lengkap
                    </a>
                    <a href="{{ route('produk.show', $detailPenjualan->produk->id) }}" class="btn btn-info">
                        <i class="mdi mdi-package-variant"></i> Lihat Detail Produk
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
