{{-- resources/views/payment.blade.php --}}
@extends('layouts.app')
@section('title', 'Pembayaran - ' . $order->order_number)

@section('content')
<div style="background:#F9F8F6; min-height:100vh; padding:80px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="bg-white rounded-4 shadow-lg p-5">

                    <!-- Header -->
                    <div class="text-center mb-5">
                        <h2 class="fw-bold">Lengkapi Pembayaran</h2>
                        <h4 class="text-brown mt-3">{{ $order->order_number }}</h4>
                        <div class="alert alert-info mt-4">
                            <strong>Batas waktu pembayaran:</strong><br>
                            <span class="fs-4 text-danger">
                                {{ now()->addHours(24)->format('d M Y H:i') }}
                            </span>
                            <br><small>(24 jam setelah pesanan dibuat)</small>
                        </div>
                    </div>

                    <!-- Total Bayar -->
                    <div class="bg-light rounded-4 p-4 text-center mb-5">
                        <p class="text-muted mb-2">Total yang harus dibayar</p>
                        <h1 class="display-4 fw-bold text-brown">
                            Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                        </h1>
                    </div>

                    <div class="row g-5">
                        <!-- QRIS -->
                        <div class="col-md-6">
                            <div class="border rounded-4 p-4 text-center">
                                <h5 class="fw-bold mb-4">QRIS All Payment</h5>
                                <img src="{{ asset('images/qris.jpg') }}" 
                                     class="img-fluid rounded shadow" 
                                     style="max-height: 320px;">
                                <p class="mt-3 text-muted small">
                                    Scan dengan GoPay, OVO, DANA, ShopeePay, LinkAja, dll
                                </p>
                            </div>
                        </div>

                        <!-- Transfer Manual -->
                        <div class="col-md-6">
                            <div class="border rounded-4 p-4">
                                <h5 class="fw-bold mb-4">Transfer Manual</h5>
                                <div class="bg-white rounded p-4 border">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <strong>BANK MANDIRI</strong><br>
                                            a.n. <strong>Najma Salwa</strong>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="text-brown">1440026133360</h5>
                                        </div>
                                    </div>
                                    <button onclick="copyRekening()" class="btn btn-outline-brown w-100">
                                        Salin Nomor Rekening
                                    </button>
                                </div>

                                <div class="alert alert-warning small mt-4">
                                    <strong>Penting:</strong> Transfer tepat sampai <u>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</u>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-5">

                    <div class="text-center">
                        <p class="text-muted">
                            Setelah transfer, pesanan akan otomatis terupdate dalam 1×24 jam<br>
                            atau kamu bisa hubungi kami di WhatsApp
                        </p>
                        <a href="{{ route('profile.orders') }}" 
                           class="btn btn-brown text-white btn-lg px-5 ms-3">
                            Lihat Status Pesanan →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyRekening() {
    navigator.clipboard.writeText('123456789012');
    alert('Nomor rekening berhasil disalin!');
}
</script>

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