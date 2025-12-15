@extends('layouts.app')

@section('title', 'Produk - Batik Nugroho')

@section('content')
<!-- Background Page -->
<div style="background-color: #F9F8F6; min-height: 100vh; padding-top: 60px; padding-bottom: 60px;">
    <div class="container">
        <div class="row">
            <!-- Sidebar Kategori -->
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="card shadow-sm border-0 rounded-4" style="background: white; height: fit-content; padding: 24px;">
                    <h5 class="text-brown fw-bold mb-4">Kategori Produk</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <a href="{{ route('produk') }}" class="kategori-link d-block py-1 px-2 rounded {{ !request('category') ? 'active-category' : '' }}">
                                Semua Produk
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li class="mb-2">
                                <a href="{{ route('produk', ['category' => $category]) }}"
                                   class="kategori-link d-block py-1 px-2 rounded {{ request('category') == $category ? 'active-category' : '' }}">
                                    {{ $category }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Daftar Produk -->
            <div class="col-md-9">
                <!-- Banner Kategori atau Semua Produk -->
                <div class="card shadow-sm border-0 rounded-4 mb-5" style="background: white; overflow: hidden;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center flex-wrap">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Batik Nugroho" class="me-4 mb-3 mb-md-0" style="width: 120px; height: 120px; object-fit: contain;">
                            <div>
                                @if(request('category'))
                                    <h3 class="text-brown fw-bold mb-2">{{ request('category') }}</h3>
                                    <p class="text-muted mb-0">Koleksi batik {{ request('category') }} dengan desain modern dan motif tradisional khas Batik Pekalongan.</p>
                                @else
                                    <h3 class="text-brown fw-bold mb-2">Semua Produk</h3>
                                    <p class="text-muted mb-0">Koleksi lengkap batik dari Batik Nugroho dalam satu tempat.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produk Grid -->
                @if($products->count() > 0)
                    <div class="row g-4" id="product-grid">
                        @foreach($products as $product)
                            <div class="col-6 col-md-4 col-lg-3 product-item">
                                <div class="card border-0 shadow-sm rounded-4 h-100 product-card">
                                    <div class="position-relative">
                                        <img src="{{ Storage::url($product->image) }}" class="card-img-top rounded-top-4" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
                                        <!-- Tampilkan label "Habis" jika semua varian stoknya 0 -->
                                            @if($product->variants->sum('stock') == 0)
                                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">Habis</span>
                                            @endif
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

                    <!-- Pagination -->
                    <!-- Custom Pagination -->
                    <div class="mt-4 d-flex justify-content-center">
                        <nav aria-label="Page navigation">
                            <ul class="pagination rounded-3 shadow-sm" style="background: white; border: 1px solid #e0e0e0;">
                                <!-- Previous Button -->
                                @if ($products->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link text-brown" style="border-right: none;">« Previous</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link text-brown" href="{{ $products->previousPageUrl() }}" style="border-right: none;">« Previous</a>
                                    </li>
                                @endif

                                <!-- Page Numbers -->
                                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if ($page == $products->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link bg-brown text-white" style="border-left: none; border-right: none;">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link text-brown" href="{{ $url }}" style="border-left: none; border-right: none;">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                <!-- Next Button -->
                                @if ($products->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link text-brown" href="{{ $products->nextPageUrl() }}" style="border-left: none;">Next »</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link text-brown" style="border-left: none;">Next »</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-box text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="text-muted">Tidak ada produk yang tersedia.</h5>
                        <p class="text-muted">Coba pilih kategori lain atau kunjungi kembali nanti.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    // Optional: smooth scroll to top when changing page
    document.addEventListener('DOMContentLoaded', function () {
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                // You may use Livewire or AJAX for smoother pagination later
                window.location.href = this.href;
            });
        });
    });
</script>