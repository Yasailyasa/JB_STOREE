@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">
                        @if(Auth::user()->role === 'admin')
                            📄 Detail Semua Penjualan
                        @else
                            📄 Detail Transaksi Saya
                        @endif
                    </h4>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table id="detail-penjualan-table" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Order</th>
                                @if(Auth::user()->role === 'admin')
                                    <th>Pelanggan</th>
                                @endif
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detailPenjualans as $index => $detail)
                            <tr>
                                <td>{{ $detailPenjualans->firstItem() + $index }}</td>
                                <td>{{ $detail->penjualanOrder->no_order }}</td>
                                @if(Auth::user()->role === 'admin')
                                    <td>{{ $detail->penjualanOrder->user->name }}</td>
                                @endif
                                <td>{{ $detail->produk->nama_produk }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                <td>{{ $detail->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('detail-penjualan.show', $detail->id) }}" class="btn btn-sm btn-info">
                                        <i class="mdi mdi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $detailPenjualans->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
