{{-- resources/views/checkout.blade.php --}}
@extends('layouts.app')

@section('title', 'Checkout - Batik Nugroho')

@section('content')
<div style="background:#F9F8F6; min-height:100vh; padding:80px 0;">
    <div class="container">
        <div class="row g-5">

            <!-- ====== FORM ALAMAT PENGIRIMAN ====== -->
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow p-5">
                    <h3 class="fw-bold mb-4 text-brown">Alamat Pengiriman</h3>

                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. Handphone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="081234567890" value="{{ old('phone') }}" required>
                                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                                       placeholder="Jalan, Gang, No. Rumah, RT/RW" value="{{ old('address') }}" required>
                                @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                                <input type="text" name="district" class="form-control @error('district') is-invalid @enderror"
                                       value="{{ old('district') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kelurahan/Desa <span class="text-danger">*</span></label>
                                <input type="text" name="village" class="form-control @error('village') is-invalid @enderror"
                                       value="{{ old('village') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kabupaten/Kota <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                                       value="{{ old('city') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Kode Pos <span class="text-danger">*</span></label>
                                <input type="text" name="postal_code" class="form-control w-50 @error('postal_code') is-invalid @enderror"
                                       value="{{ old('postal_code') }}" required>
                                @error('postal_code') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brown text-white px-5 py-3 mt-5 fw-bold rounded-3">
                            BELI SEKARANG
                        </button>
                    </form>
                </div>
            </div>

            <!-- ====== RINGKASAN PESANAN (PAKAI $cart SAJA) ====== -->
            <div class="col-lg-4">
                <div class="bg-white rounded-4 shadow p-4 sticky-top" style="top:100px;">
                    <h5 class="fw-bold mb-4">Ringkasan Pesanan</h5>

                    @php $subtotal = 0; @endphp

                    @forelse($cart as $item)
                        @php $subtotal += $item['price'] * $item['quantity']; @endphp
                        <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                            <img src="{{ Storage::url($item['image']) }}"
                                 class="rounded me-3"
                                 style="width:70px; height:70px; object-fit:cover;">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $item['name'] }}</h6>
                                <small class="text-muted">
                                    {{ $item['color'] !== '-' ? $item['color'] : '' }}
                                    {{ $item['size'] !== '-' ? '/ ' . $item['size'] : '' }}
                                </small>
                                <div class="d-flex justify-content-between mt-1">
                                    <span>x{{ $item['quantity'] }}</span>
                                    <strong>Rp {{ number_format($item['price'] * $item['quantity'], 0,',','.') }}</strong>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center">Keranjang kosong</p>
                    @endforelse

                    <div class="pt-3 border-top">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong>Rp {{ number_format($subtotal, 0,',','.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Ongkos Kirim</span>
                            <strong>Rp 20.000</strong>
                        </div>
                        <div class="d-flex justify-content-between fs-4 fw-bold text-brown">
                            <span>Total Bayar</span>
                            <span>Rp {{ number_format($subtotal + 20000, 0,',','.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .text-brown { color: #8B4513 !important; }
    .btn-brown {
        background: #8B4513;
        border: none;
    }
    .btn-brown:hover {
        background: #723A0F;
    }
</style>
@endsection