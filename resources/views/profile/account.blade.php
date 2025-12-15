@extends('layouts.app')

@section('title', 'Akun Saya - Batik Nugroho')

@section('content')
<div style="background-color: #F9F8F6; min-height: 100vh; padding-top: 60px; padding-bottom: 60px;">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4" style="background: white; height: fit-content; padding: 24px;">
                    <h5 class="fw-bold mb-4">{{ Auth::user()->name }}</h5>
                    <ul class="list-unstyled">
                        
                        <li class="mb-3">
                            <a href="{{ route('profile') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark fw-bold bg-light">
                                <i class="bi bi-person me-2"></i> Akun Saya
                            </a>
                        </li>
                        
                        <li class="mb-3">
                            <a href="{{ route('profile.orders') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark">
                                <i class="bi bi-bag me-2"></i> Pesanan Saya
                            </a>
                        </li>

                        @if(Route::has('profile.addresses'))
                        <li class="mb-3">
                            <a href="{{ route('profile.addresses') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark">
                                <i class="bi bi-geo-alt me-2"></i> Alamat
                            </a>
                        </li>
                        @endif

                        @if(Route::has('profile.edit'))
                        <li class="mb-3">
                            <a href="{{ route('profile.edit') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark">
                                <i class="bi bi-pencil me-2"></i> Edit Profil
                            </a>
                        </li>
                        @endif

                        <li class="mb-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-link text-danger text-decoration-none p-0 w-100 text-start px-3 py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-5">
                        
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <div>
                                <h2 class="fw-bold mb-1">Hi, {{ Auth::user()->name }}</h2>
                                <p class="text-muted mb-0">Selamat datang kembali di Batik Nugroho</p>
                            </div>
                            
                            @if(Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline-brown btn-sm rounded-3">
                                <i class="bi bi-pencil"></i> Edit Profil
                            </a>
                            @endif
                        </div>

                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <div class="border rounded-4 p-4 text-center h-100 bg-light">
                                    <h1 class="fw-bold text-brown display-4 mb-2">
                                        {{-- Hitung otomatis dari database --}}
                                        {{ \App\Models\Order::where('user_id', Auth::id())->count() }}
                                    </h1>
                                    <span class="text-muted">Total Pesanan</span>
                                    <a href="{{ route('profile.orders') }}" class="btn btn-sm btn-link text-brown d-block mt-2 text-decoration-none">
                                        Lihat Riwayat &rarr;
                                    </a>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="border rounded-4 p-4 text-center h-100 bg-light">
                                    <h1 class="fw-bold text-brown display-4 mb-2">
                                        {{-- Hitung otomatis dari session --}}
                                        {{ count(session('cart', [])) }}
                                    </h1>
                                    <span class="text-muted">Item di Keranjang</span>
                                    <a href="{{ route('keranjang') }}" class="btn btn-sm btn-link text-brown d-block mt-2 text-decoration-none">
                                        Lihat Keranjang &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3">Informasi Akun</h5>
                        <div class="p-4 rounded-4 border bg-white">
                            <div class="row mb-3">
                                <div class="col-md-4 text-muted">Nama Lengkap</div>
                                <div class="col-md-8 fw-bold">{{ Auth::user()->name }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4 text-muted">Email</div>
                                <div class="col-md-8 fw-bold">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 text-muted">Bergabung Sejak</div>
                                <div class="col-md-8 fw-bold">{{ Auth::user()->created_at->format('d M Y') }}</div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection