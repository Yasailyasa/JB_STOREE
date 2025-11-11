@extends('layouts.master')
@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add New Product</h4>
                    <p class="card-subtitle">Fill in the form below to add a new product</p>
                </div>
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>An error occurred:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_produk">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_produk') is-invalid @enderror"
                                           id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required>
                                    @error('nama_produk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_produk">Game Account Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('jenis_produk') is-invalid @enderror"
                                            id="jenis_produk" name="jenis_produk" required>
                                        <option value="">Select Game Account Type</option>
                                        <option value="Gold And Glory" {{ old('jenis_produk') == 'GNG' ? 'selected' : '' }}>Gold And Glory</option>
                                        <option value="Free Fire" {{ old('jenis_produk') == 'FF' ? 'selected' : '' }}>Free Fire</option>
                                        <option value="Mobillegend" {{ old('jenis_produk') == 'ML' ? 'selected' : '' }}>Mobillegend</option>
                                        <option value="Genshin Impact" {{ old('jenis_produk') == 'GI' ? 'selected' : '' }}>Genshin Impact</option>
                                        
                                    </select>
                                    @error('jenis_produk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="keterangan">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                      id="keterangan" name="keterangan" rows="3" required>{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harga">Base Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                               id="harga" name="harga" value="{{ old('harga') }}" min="0" step="0.01" required>
                                        @error('harga')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="harga_jual">Selling Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control @error('harga_jual') is-invalid @enderror"
                                               id="harga_jual" name="harga_jual" value="{{ old('harga_jual') }}" min="0" step="0.01" required>
                                        @error('harga_jual')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="diskon">Discount (%)</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('diskon') is-invalid @enderror"
                                               id="diskon" name="diskon" value="{{ old('diskon', 0) }}" min="0" max="100" step="0.01">
                                        <div class="input-group-append">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        @error('diskon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Discount in percent (0-100). Effective price will be calculated automatically.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Effective Price After Discount</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="text" class="form-control" id="harga_efektif" readonly value="Rp 0">
                                    </div>
                                    <small class="form-text text-muted">Price to be charged after discount</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stok_awal">Initial Stock <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('stok_awal') is-invalid @enderror"
                                           id="stok_awal" name="stok_awal" value="{{ old('stok_awal') }}" min="0" required>
                                    @error('stok_awal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stok">Current Stock <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                           id="stok" name="stok" value="{{ old('stok') }}" min="0" required>
                                    @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="gambar">Product Image</label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                                   id="gambar" name="gambar" accept="image/*">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Format: JPG, PNG, GIF. Max 2MB</small>
                        </div>

                        <div class="form-group">
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Save Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hargaJualInput = document.getElementById('harga_jual');
    const diskonInput = document.getElementById('diskon');
    const hargaEfektifInput = document.getElementById('harga_efektif');

    function updateHargaEfektif() {
        const hargaJual = parseFloat(hargaJualInput.value) || 0;
        const diskon = parseFloat(diskonInput.value) || 0;
        const hargaEfektif = hargaJual * (1 - diskon / 100);
        hargaEfektifInput.value = 'Rp ' + hargaEfektif.toLocaleString('id-ID');
    }

    hargaJualInput.addEventListener('input', updateHargaEfektif);
    diskonInput.addEventListener('input', updateHargaEfektif);

    // Initial calculation
    updateHargaEfektif();
});
</script>

@endsection
