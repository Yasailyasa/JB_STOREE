@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">📄 Detail Order: {{ $penjualanOrder->no_order }}</h4>
                    <a href="{{ route('penjualan-order.index') }}" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Order Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card border-info">
                            <div class="card-body">
                                <h5 class="card-title">Informasi Order</h5>
                                <p><strong>No Order:</strong> {{ $penjualanOrder->no_order }}</p>
                                @if(Auth::user()->role === 'admin')
                                    <p><strong>Pelanggan:</strong> {{ $penjualanOrder->user->name }}</p>
                                    <p><strong>Email:</strong> {{ $penjualanOrder->user->email }}</p>
                                @endif
                                <p><strong>Tanggal Order:</strong> {{ $penjualanOrder->tanggal_order->format('d M Y H:i') }}</p>
                                <p><strong>Status:</strong>
                                    <span class="badge
                                        @if($penjualanOrder->status === 'pending') badge-warning
                                        @elseif($penjualanOrder->status === 'confirmed') badge-info
                                        @elseif($penjualanOrder->status === 'processing') badge-primary
                                        @elseif($penjualanOrder->status === 'shipped') badge-secondary
                                        @elseif($penjualanOrder->status === 'delivered') badge-success
                                        @else badge-danger
                                        @endif">
                                        {{ ucfirst($penjualanOrder->status) }}
                                    </span>
                                </p>
                                @if($penjualanOrder->catatan)
                                    <p><strong>Catatan:</strong> {{ $penjualanOrder->catatan }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-body">
                                <h5 class="card-title">Ringkasan Pembayaran</h5>
                                <h3 class="text-success">Total: Rp {{ number_format($penjualanOrder->total_harga, 0, ',', '.') }}</h3>
                                <p>Jumlah Item: {{ $penjualanOrder->detailPenjualans->sum('jumlah') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Items -->
                <div class="card">
                    <div class="card-header">
                        <h5>Detail Produk</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Nama Produk</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Diskon</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penjualanOrder->detailPenjualans as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($detail->produk->gambar)
                                                <img src="{{ asset('storage/' . $detail->produk->gambar) }}" alt="{{ $detail->produk->nama_produk }}" width="50" height="50" class="rounded">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>{{ $detail->produk->nama_produk }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td>{{ $detail->diskon }}%</td>
                                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">Total:</th>
                                        <th>Rp {{ number_format($penjualanOrder->total_harga, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Admin Actions -->
                @if(Auth::user()->role === 'admin')
                    <div class="mt-4">
                        <a href="{{ route('penjualan-order.edit', $penjualanOrder->id) }}" class="btn btn-warning">
                            <i class="mdi mdi-pencil"></i> Edit Status
                        </a>
                        <form action="{{ route('penjualan-order.destroy', $penjualanOrder->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus order ini?')">
                                <i class="mdi mdi-delete"></i> Hapus Order
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
