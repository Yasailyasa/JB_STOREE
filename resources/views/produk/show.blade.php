@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">Detail Produk</h4>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="img-fluid rounded">
                        @else
                            <div class="text-center p-4 bg-light rounded">
                                <i class="mdi mdi-image-off mdi-48px text-muted"></i>
                                <p class="text-muted mt-2">Tidak ada gambar</p>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">Nama Produk:</th>
                                <td>{{ $produk->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th>Keterangan:</th>
                                <td>{{ $produk->keterangan }}</td>
                            </tr>
                            <tr>
                                <th>Harga Pokok:</th>
                                <td><strong class="text-primary">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <th>Harga Jual:</th>
                                <td><strong class="text-success">Rp {{ number_format($produk->harga_jual ?? 0, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <th>Diskon:</th>
                                <td>{{ $produk->diskon ?? 0 }}%</td>
                            </tr>
                            <tr>
                                <th>Jenis Produk:</th>
                                <td>{{ ucfirst($produk->jenis_produk ?? 'N/A') }}</td>
                            </tr>
                            <tr>
                                <th>Stok Awal:</th>
                                <td>{{ $produk->stok_awal ?? 0 }} unit</td>
                            </tr>
                            <tr>
                                <th>Stok Saat Ini:</th>
                                <td>
                                    <span class="badge {{ $produk->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                                        {{ $produk->stok }} {{ $produk->stok > 1 ? 'unit' : 'unit' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat:</th>
                                <td>{{ $produk->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate:</th>
                                <td>{{ $produk->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning">
                                    <i class="mdi mdi-pencil"></i> Edit Produk
                                </a>
                                <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="d-inline ml-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        <i class="mdi mdi-delete"></i> Hapus Produk
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
