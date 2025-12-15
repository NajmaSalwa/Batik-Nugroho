@extends('layouts.app')

@section('title', 'Pesanan Saya - Batik Nugroho')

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
                            <a href="{{ route('profile.orders') }}" class="d-block py-2 px-3 rounded text-decoration-none text-dark fw-bold bg-light">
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
                    <div class="card-body p-4">
                        <h2 class="fw-bold mb-4">Riwayat Pesanan</h2>

                        {{-- BAGIAN TABS (Menu Atas) SUDAH DIHAPUS DISINI --}}

                        @if($orders->isEmpty())
                            {{-- TAMPILAN JIKA KOSONG --}}
                            <div class="text-center py-5 bg-light rounded-3">
                                <i class="bi bi-bag-x fs-1 text-muted mb-3"></i>
                                <h5 class="text-muted">Kamu belum memiliki pesanan</h5>
                                <a href="{{ route('produk') }}" class="btn btn-brown mt-3 text-white">Mulai Belanja</a>
                            </div>
                        @else
                            {{-- TAMPILAN JIKA ADA DATA --}}
                            <div class="d-flex flex-column gap-3">
                                @foreach($orders as $order)
                                    <div class="border rounded-3 p-3 bg-white">
                                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                            <div>
                                                <small class="text-muted">No. Pesanan: <strong>{{ $order->order_number }}</strong></small>
                                                <span class="mx-2">|</span>
                                                <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                                            </div>
                                            
                                            @php
                                                $statusColor = 'secondary';
                                                $statusText = ucfirst($order->status);
                                                
                                                if($order->status == 'waiting_payment') {
                                                    $statusColor = 'warning text-dark';
                                                    $statusText = 'Menunggu Pembayaran';
                                                } elseif($order->status == 'paid') {
                                                    $statusColor = 'info text-white';
                                                    $statusText = 'Sudah Dibayar';
                                                } elseif($order->status == 'packed') {
                                                    $statusColor = 'primary';
                                                    $statusText = 'Sedang Dikemas';
                                                } elseif($order->status == 'shipped') {
                                                    $statusColor = 'primary';
                                                    $statusText = 'Sedang Dikirim';
                                                } elseif($order->status == 'completed') {
                                                    $statusColor = 'success';
                                                    $statusText = 'Selesai';
                                                } elseif($order->status == 'cancelled') {
                                                    $statusColor = 'danger';
                                                    $statusText = 'Dibatalkan';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}">{{ $statusText }}</span>
                                        </div>

                                        <div class="d-flex gap-3 align-items-center">
                                            
                                            {{-- CEK ITEM --}}
                                            @php $firstItem = $order->items->first(); @endphp

                                            @if($firstItem)
                                                <img src="{{ Storage::url($firstItem->image) }}" 
                                                     class="rounded" style="width: 60px; height: 60px; object-fit: cover;">

                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 fw-bold">{{ $firstItem->product_name }}</h6>
                                                    <small class="text-muted">
                                                        {{ $order->items->count() > 1 ? '+ ' . ($order->items->count() - 1) . ' produk lainnya' : 'x ' . $firstItem->quantity }}
                                                    </small>
                                                </div>
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="bi bi-exclamation-triangle text-warning"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-1 text-danger">Data Produk Tidak Tersedia</h6>
                                                    <small class="text-muted">Hubungi admin untuk info.</small>
                                                </div>
                                            @endif

                                            <div class="text-end">
                                                <small class="text-muted d-block">Total Belanja</small>
                                                <strong class="fs-5 text-brown">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                                            @if($order->status == 'waiting_payment')
                                                <a href="{{ route('payment.show', $order->order_number) }}" class="btn btn-sm btn-brown text-white px-4">
                                                    Bayar Sekarang
                                                </a>
                                            @endif
                                            <a href="#" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection