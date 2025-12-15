@extends('layouts.app')

@section('title', 'Edit Profil - Batik Nugroho')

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
                        @if(Route::has('profile.addresses'))
                        <li class="mb-3">
                            <a href="{{ route('profile.addresses') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark">
                                <i class="bi bi-geo-alt me-2"></i> Alamat
                            </a>
                        </li>
                        @endif
                        <li class="mb-3">
                            <a href="{{ route('profile.edit') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark fw-bold bg-light">
                                <i class="bi bi-pencil me-2"></i> Edit Profil
                            </a>
                        </li>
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
                        <h2 class="fw-bold mb-4">Edit Profil</h2>

                        {{-- Alert Sukses --}}
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>Profil berhasil diperbarui!</div>
                            </div>
                        @endif

                        {{-- FORM START --}}
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            {{-- Input Nama --}}
                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold text-muted">Nama Lengkap</label>
                                <input type="text" 
                                       class="form-control form-control-lg bg-light border-0" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name', Auth::user()->name) }}" 
                                       required autofocus autocomplete="name"
                                       style="padding: 15px;">
                                @error('name')
                                    <div class="text-danger mt-2 small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Input Email --}}
                            <div class="mb-5">
                                <label for="email" class="form-label fw-bold text-muted">Alamat Email</label>
                                <input type="email" 
                                       class="form-control form-control-lg bg-light border-0" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email', Auth::user()->email) }}" 
                                       required autocomplete="username"
                                       style="padding: 15px;">
                                @error('email')
                                    <div class="text-danger mt-2 small">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Tombol Simpan --}}
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-brown text-white px-5 py-3 rounded-3 fw-bold">
                                    Simpan Perubahan
                                </button>
                                <a href="{{ route('profile') }}" class="btn btn-outline-secondary px-4 py-3 rounded-3">
                                    Batal
                                </a>
                            </div>
                        </form>
                        {{-- FORM END --}}

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection