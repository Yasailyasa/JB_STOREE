@extends('layouts.master')
@section('content')
          



<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title">
                        @if(Auth::user()->role === 'admin')
                            Daftar Produk (Admin)
                        @else
                            Daftar Produk
                        @endif
                    </h4>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('produk.create') }}" class="btn btn-primary">
                            <i class="mdi mdi-plus"></i> Tambah Produk
                        </a>
                    @endif
                </div>



                <div class="table-responsive">
                    <table id="produk-table" class="table table-striped table-bordered display">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Jenis</th>
                                <th>Harga Pokok</th>
                                <th>Harga Jual</th>
                                <th>Diskon</th>
                                <th>Stok Awal</th>
                                <th>Stok Saat Ini</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produks as $index => $produk)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($produk->gambar)
                                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" width="50" height="50" class="rounded">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ ucfirst($produk->jenis_produk ?? 'N/A') }}</td>
                                <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($produk->harga_jual ?? 0, 0, ',', '.') }}</td>
                                <td>{{ $produk->diskon ?? 0 }}%</td>
                                <td>{{ $produk->stok_awal ?? 0 }}</td>
                                <td>{{ $produk->stok }}</td>
                                @if(Auth::user()->role === 'admin')
                                    <td>
                                        <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="mdi mdi-eye"></i> Lihat
                                        </a>
                                   
                                            </button>
                                        </form>
                                    </td>
                                @else
                                    <td>
                                        <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="mdi mdi-eye"></i> Lihat
                                        </a>
                                    </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
