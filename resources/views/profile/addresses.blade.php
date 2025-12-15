@extends('layouts.app')

@section('title', 'Alamat Saya - Batik Nugroho')

@section('content')
<div style="background-color: #F9F8F6; min-height: 100vh; padding-top: 60px; padding-bottom: 60px;">
    <div class="container">
        <div class="row g-4">
            
            <div class="col-md-3">
                <div class="card shadow-sm border-0 rounded-4" style="background: white; height: fit-content; padding: 24px;">
                    <h5 class="fw-bold mb-4">{{ Auth::user()->name }}</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <a href="{{ route('profile') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark">
                                <i class="bi bi-person me-2"></i> Akun Saya
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="{{ route('profile.orders') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark">
                                <i class="bi bi-bag me-2"></i> Pesanan Saya
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="{{ route('profile.addresses') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark fw-bold bg-light">
                                <i class="bi bi-geo-alt me-2"></i> Alamat
                            </a>
                        </li>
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
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="fw-bold mb-0">Alamat Saya</h2>
                            <button class="btn btn-brown text-white rounded-3">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Alamat
                            </button>
                        </div>
                        
                        <hr>

                        <div class="text-center py-5 bg-light rounded-3 mt-4">
                            <i class="bi bi-geo-alt fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada alamat tersimpan</h5>
                            <p class="text-muted small">Silakan tambahkan alamat pengiriman baru.</p>
                        </div>
                        
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection