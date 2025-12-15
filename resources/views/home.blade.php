@extends('layouts.app')

@section('content')
<div style="background-color: #EDE8DC; min-height: 100vh;">

    <section 
        class="hero-section position-relative text-center d-flex align-items-center justify-content-center overflow-hidden"
        style="height: 85vh; background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/banner.jpg') }}'); background-size: cover; background-position: center;"
    >
        <div class="container position-relative z-2 text-white">
            <h2 class="fw-semibold" style="font-size: 1.4rem; letter-spacing: 1px;">Dari Pekalongan untuk Indonesia</h2>
            <h1 class="fw-bold display-3 mt-2 mb-3" style="font-family: 'Playfair Display', serif;">BATIK NUGROHO</h1>
            <p class="lead px-3 px-md-5">Mengangkat budaya Pekalongan dengan sentuhan modern. Setiap helai kain adalah warisan, setiap motif adalah cerita.</p>
            <a href="{{ route('produk') }}" class="btn btn-light btn-lg mt-4 px-5 rounded-pill fw-bold text-brown shadow-sm">Jelajahi Koleksi</a>
        </div>
    </section>

    <section class="py-5" style="background-color: #F9F8F6;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-brown">Koleksi Terbaru</h2>
                <p class="text-muted mt-2">Motif klasik Pekalongan, diolah dengan desain modern untuk generasi masa kini.</p>
            </div>

            @if($latestProducts && $latestProducts->count() > 0)
                <div class="row g-4" id="latest-products">
                    @foreach($latestProducts as $product)
                        <div class="col-6 col-md-4 col-lg-3 product-item">
                            <div class="card border-0 shadow-sm rounded-4 h-100 product-card">
                                <div class="position-relative">
                                    {{-- Gambar Produk --}}
                                    <img src="{{ Storage::url($product->image) }}" 
                                         class="card-img-top rounded-top-4" 
                                         alt="{{ $product->name }}" 
                                         style="height: 220px; object-fit: cover;">
                                    
                                    {{-- BAGIAN LABEL 'HABIS' SUDAH DIHAPUS DI SINI --}}
                                    
                                </div>
                                <div class="card-body text-center p-3">
                                    <h6 class="card-title fw-bold text-dark mb-1" style="font-size: 1.05rem;">{{ Str::limit($product->name, 28) }}</h6>
                                    <p class="card-text text-brown fw-semibold mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <a href="{{ route('produk.detail', $product->id) }}" class="btn btn-brown w-100 py-2 rounded-3">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('produk') }}" class="btn btn-outline-brown px-4 py-2 rounded-pill fw-semibold">Lihat Semua Produk</a>
                </div>
            @else
                <div class="text-center py-5">
                    <p class="text-muted">Belum ada produk tersedia.</p>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection