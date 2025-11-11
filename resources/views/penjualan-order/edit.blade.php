@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">✏️ Edit Status Order: {{ $penjualanOrder->no_order }}</h4>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('penjualan-order.update', $penjualanOrder->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="status" class="form-label">Status Order</label>
                        <select name="status" class="form-control" required>
                            <option value="pending" {{ $penjualanOrder->status === 'pending' ? 'selected' : '' }}>Pending</option> Pending → 
                            <option value="confirmed" {{ $penjualanOrder->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="processing" {{ $penjualanOrder->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $penjualanOrder->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $penjualanOrder->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $penjualanOrder->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('penjualan-order.show', $penjualanOrder->id) }}" class="btn btn-secondary">
                            <i class="mdi mdi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
