@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Produk: {{ $product->name }}</h3>
                </div>
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Nama -->
                        <div class="form-group">
                            <label for="name">Nama Produk</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Kategori -->
                        <div class="form-group">
                            <label for="category">Kategori</label>
                            <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                <option value="">Pilih</option>
                                <option value="Wanita" {{ old('category', $product->category) == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                                <option value="Pria" {{ old('category', $product->category) == 'Pria' ? 'selected' : '' }}>Pria</option>
                                <option value="Anak" {{ old('category', $product->category) == 'Anak' ? 'selected' : '' }}>Anak</option>
                                <option value="Lainnya" {{ old('category', $product->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Harga -->
                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="Draft" {{ old('status', $product->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Active" {{ old('status', $product->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Scheduled" {{ old('status', $product->status) == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Gambar -->
                        <div class="form-group">
                            <label>Gambar Produk (kosongkan jika tidak ingin ganti)</label>
                            <input type="file" name="image" class="form-control-file @error('image') is-invalid @enderror">
                            @if($product->image)
                                <div class="mt-2">
                                    <p>Gambar saat ini:</p>
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" width="100" class="img-thumbnail">
                                </div>
                            @endif
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $product->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- === GANTI DARI SINI === -->
                        <div class="form-group">
                            <h5>Stok per Warna & Ukuran</h5>
                            <div id="variants">
                                @if($product->variants->count() > 0)
                                    @foreach($product->variants as $index => $variant)
                                        <div class="variant-row mb-2 d-flex gap-2">
                                            <input type="text" name="variants[{{ $index }}][color]" placeholder="Warna" class="form-control" value="{{ $variant->color }}" required>
                                            <input type="text" name="variants[{{ $index }}][size]" placeholder="Ukuran" class="form-control" value="{{ $variant->size }}" required>
                                            <input type="number" name="variants[{{ $index }}][stock]" placeholder="Stok" class="form-control" value="{{ $variant->stock }}" required min="0">
                                            <button type="button" class="btn btn-sm btn-danger remove-variant">Hapus</button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="variant-row mb-2 d-flex gap-2">
                                        <input type="text" name="variants[0][color]" placeholder="Warna" class="form-control" required>
                                        <input type="text" name="variants[0][size]" placeholder="Ukuran" class="form-control" required>
                                        <input type="number" name="variants[0][stock]" placeholder="Stok" class="form-control" required min="0" value="0">
                                        <button type="button" class="btn btn-sm btn-danger remove-variant">Hapus</button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" id="add-variant" class="btn btn-sm btn-secondary mt-2">+ Tambah Varian</button>
                        </div>
                        <!-- === SAMPAI SINI === -->
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-default">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Tambah/Hapus Varian -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hitung jumlah varian yang sudah ada
    let variantIndex = {{ $product->variants->count() > 0 ? $product->variants->count() : 1 }};

    document.getElementById('add-variant').addEventListener('click', function() {
        const container = document.getElementById('variants');
        const newRow = `
            <div class="variant-row mb-2 d-flex gap-2">
                <input type="text" name="variants[${variantIndex}][color]" placeholder="Warna" class="form-control" required>
                <input type="text" name="variants[${variantIndex}][size]" placeholder="Ukuran" class="form-control" required>
                <input type="number" name="variants[${variantIndex}][stock]" placeholder="Stok" class="form-control" required min="0" value="0">
                <button type="button" class="btn btn-sm btn-danger remove-variant">Hapus</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', newRow);
        variantIndex++;
    });

    document.getElementById('variants').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-variant')) {
            e.target.closest('.variant-row').remove();
        }
    });
});
</script>
@endsection