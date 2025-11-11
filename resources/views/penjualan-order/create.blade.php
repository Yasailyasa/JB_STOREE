@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">🛒 Buat Order Penjualan Baru</h4>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('penjualan-order.store') }}" id="order-form">
                    @csrf

                    <!-- Produk Selection -->
                    <div class="form-group">
                        <label for="produk" class="form-label">Pilih Produk</label>
                        <div id="produk-container">
                            <div class="produk-item mb-3 p-3 border rounded">
                                <div class="row">
                                    <div class="col-md-5">
                                        <select name="produk_id[]" class="form-control produk-select" required>
                                            <option value="">Pilih Produk</option>
                                            @foreach($produks as $produk)
                                                @php
                                                    $hargaAsli = $produk->harga_jual ?? $produk->harga;
                                                    $hargaEfektif = $hargaAsli * (1 - ($produk->diskon ?? 0) / 100);
                                                @endphp
                                                <option value="{{ $produk->id }}" data-harga="{{ $hargaEfektif }}" data-diskon="{{ $produk->diskon ?? 0 }}" data-stok="{{ $produk->stok }}">
                                                    {{ $produk->nama_produk }} - Rp {{ number_format($hargaEfektif, 0, ',', '.') }} @if($produk->diskon > 0)(Diskon: {{ $produk->diskon }}%)@endif (Stok: {{ $produk->stok }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="jumlah[]" class="form-control jumlah-input" placeholder="Jumlah" min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" class="form-control harga-display" readonly placeholder="Harga">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" class="form-control diskon-display" readonly placeholder="Diskon">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" class="form-control harga-akhir-display" readonly placeholder="Harga Akhir">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger remove-produk" style="display: none;">
                                            <i class="mdi mdi-minus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary" id="add-produk">
                            <i class="mdi mdi-plus"></i> Tambah Produk Lain
                        </button>
                    </div>

                    <!-- Catatan -->
                    <div class="form-group">
                        <label for="catatan" class="form-label">Catatan (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tambahkan catatan untuk order ini..."></textarea>
                    </div>

                    <!-- Total -->
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Total: <span id="total-harga">Rp 0</span></h5>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-cart-plus"></i> Buat Order
                        </button>
                        <a href="{{ route('penjualan-order.index') }}" class="btn btn-secondary">
                            <i class="mdi mdi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let produkIndex = 1;

    // Add produk button
    document.getElementById('add-produk').addEventListener('click', function() {
        const container = document.getElementById('produk-container');
        const produkItem = container.querySelector('.produk-item').cloneNode(true);

        // Reset values
        produkItem.querySelector('.produk-select').value = '';
        produkItem.querySelector('.jumlah-input').value = '';
        produkItem.querySelector('.harga-display').value = '';
        produkItem.querySelector('.diskon-display').value = '';
        produkItem.querySelector('.harga-akhir-display').value = '';
        produkItem.querySelector('.remove-produk').style.display = 'block';

        container.appendChild(produkItem);
        produkIndex++;
    });

    // Remove produk button
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-produk') || e.target.closest('.remove-produk')) {
            e.target.closest('.produk-item').remove();
            calculateTotal();
        }
    });

    // Calculate on change
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('produk-select') || e.target.classList.contains('jumlah-input')) {
            calculateTotal();
        }
    });

    function calculateTotal() {
        let total = 0;
        const produkItems = document.querySelectorAll('.produk-item');

        produkItems.forEach(item => {
            const select = item.querySelector('.produk-select');
            const jumlahInput = item.querySelector('.jumlah-input');
            const hargaDisplay = item.querySelector('.harga-display');
            const diskonDisplay = item.querySelector('.diskon-display');
            const hargaAkhirDisplay = item.querySelector('.harga-akhir-display');

            if (select.value && jumlahInput.value) {
                const harga = parseFloat(select.selectedOptions[0].getAttribute('data-harga'));
                const diskon = parseFloat(select.selectedOptions[0].getAttribute('data-diskon')) || 0;
                const jumlah = parseInt(jumlahInput.value);
                const hargaSetelahDiskon = harga * (1 - (diskon / 100));
                const subtotal = hargaSetelahDiskon * jumlah;

                hargaDisplay.value = 'Rp ' + harga.toLocaleString('id-ID');
                diskonDisplay.value = diskon + '%';
                hargaAkhirDisplay.value = 'Rp ' + hargaSetelahDiskon.toLocaleString('id-ID');
                total += subtotal;
            }
        });

        document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }
});
</script>

@endsection
