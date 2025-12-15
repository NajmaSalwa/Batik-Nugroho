{{-- resources/views/checkout-success.blade.php --}}
@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Batik Nugroho')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background:#F9F8F6;">
    <div class="text-center bg-white rounded-4 shadow p-5" style="max-width: 560px;">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
        <h2 class="mt-4 fw-bold text-dark">Pesanan Berhasil!</h2>
        <p class="text-muted mt-3 fs-5">
            Terima kasih telah berbelanja di Batik Nugroho.<br>
            Kami akan segera menghubungi Anda untuk konfirmasi.
        </p>

        <div class="d-flex gap-3 justify-content-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-outline-brown px-4 py-2">
                Kembali ke Home
            </a>
            <a href="{{ route('keranjang') }}" class="btn btn-brown text-white px-4 py-2">
                Lihat Keranjang
            </a>
        </div>
    </div>
</div>
@endsection