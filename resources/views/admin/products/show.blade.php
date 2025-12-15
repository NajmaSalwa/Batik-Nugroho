@extends('layouts.admin')

@section('title', 'Detail Produk: ' . $product->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Produk</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-secondary">Kembali ke Daftar</a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>ID Produk:</label>
                                <p>{{ $product->id }}</p>
                            </div>
                            <div class="form-group">
                                <label>Nama:</label>
                                <p>{{ $product->name }}</p>
                            </div>
                            <div class="form-group">
                                <label>Kategori:</label>
                                <p>{{ $product->category }}</p>
                            </div>
                            <div class="form-group">
                                <label>Harga:</label>
                                <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi:</label>
                                <p>{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>
                            </div>
                            <div class="form-group">
                                <label>Pilihan Warna:</label>
                                <p>
                                    @if($product->color_options && is_array($product->color_options) && count($product->color_options) > 0)
                                        {{ implode(', ', $product->color_options) }}
                                    @else
                                        Tidak ada pilihan warna.
                                    @endif
                                </p>
                            </div>
                            <div class="form-group">
                                <label>Pilihan Ukuran:</label>
                                <p>
                                    @if($product->size_options && is_array($product->size_options) && count($product->size_options) > 0)
                                        {{ implode(', ', $product->size_options) }}
                                    @else
                                        Tidak ada pilihan ukuran.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gambar Produk:</label>
                                @if($product->image)
                                    <div>
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded shadow-sm">
                                    </div>
                                @else
                                    <p>Tidak ada gambar.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
                    </form>
                </div>
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
@endsection