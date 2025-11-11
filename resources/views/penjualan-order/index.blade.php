@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">
                        @if(Auth::user()->role === 'admin')
                            📋 Daftar Semua Penjualan
                        @else
                            📋 Riwayat Transaksi Saya
                        @endif
                    </h4>
                    @if(Auth::user()->role === 'user')
                        <a href="{{ route('penjualan-order.create') }}" class="btn btn-primary">
                            <i class="mdi mdi-plus"></i> Buat Order Baru
                        </a>
                    @endif
                </div>



                <div class="table-responsive">
                    <table id="penjualan-order-table" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No Order</th>
                                @if(Auth::user()->role === 'admin')
                                    <th>Pelanggan</th>
                                @endif
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Tanggal Order</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualanOrders as $index => $order)
                            <tr>
                                <td>{{ $penjualanOrders->firstItem() + $index }}</td>
                                <td>{{ $order->no_order }}</td>
                                @if(Auth::user()->role === 'admin')
                                    <td>{{ $order->user->name }}</td>
                                @endif
                                <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge
                                        @if($order->status === 'pending') badge-warning
                                        @elseif($order->status === 'confirmed') badge-info
                                        @elseif($order->status === 'processing') badge-primary
                                        @elseif($order->status === 'shipped') badge-secondary
                                        @elseif($order->status === 'delivered') badge-success
                                        @else badge-danger
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->tanggal_order->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('penjualan-order.show', $order->id) }}" class="btn btn-sm btn-info">
                                        <i class="mdi mdi-eye"></i> Detail
                                    </a>
                                    @if(Auth::user()->role === 'admin')
                                        <a href="{{ route('penjualan-order.edit', $order->id) }}" class="btn btn-sm btn-warning">
                                            <i class="mdi mdi-pencil"></i> Edit Status
                                        </a>
                                        <form action="{{ route('penjualan-order.destroy', $order->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus order ini?')">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $penjualanOrders->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
