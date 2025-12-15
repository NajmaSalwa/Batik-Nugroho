@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')

{{-- Tambahkan SweetAlert & FontAwesome (Jika belum ada di layout) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* CSS Tambahan untuk "Smooth Look" */
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: 0.3s;
    }
    .badge-soft-warning { background-color: #fff3cd; color: #856404; }
    .badge-soft-success { background-color: #d4edda; color: #155724; }
    .badge-soft-primary { background-color: #cce5ff; color: #004085; }
    .badge-soft-info { background-color: #d1ecf1; color: #0c5460; }
    .badge-soft-danger { background-color: #f8d7da; color: #721c24; }
    .badge-soft-secondary { background-color: #e2e3e5; color: #383d41; }
    
    .badge { padding: 8px 12px; border-radius: 8px; font-weight: 600; font-size: 0.75rem; }
    .card { border-radius: 15px; border: none; }
    .form-select-sm { border-radius: 8px; border: 1px solid #e3e6f0; }
    .btn-update { border-radius: 8px; }
</style>

<div class="d-flex justify-content-between align-items-center pt-3 pb-4 mb-3 border-bottom">
    <div>
        <h1 class="h3 text-gray-800 mb-0">Pesanan Masuk</h1>
        <small class="text-muted">Kelola semua transaksi terbaru di sini</small>
    </div>
</div>

{{-- Flash Message dengan SweetAlert --}}
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000,
        toast: true,
        position: 'top-end'
    });
</script>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" width="100%" cellspacing="0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="py-3 ps-4 border-0" width="5%">ID</th>
                        <th class="py-3 border-0" width="35%">Info Pengiriman</th>
                        <th class="py-3 border-0" width="15%">Total</th>
                        <th class="py-3 border-0" width="15%">Status</th>
                        <th class="py-3 border-0 pe-4" width="30%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#{{ $order->order_number ?? $order->id }}</td>

                        <td>
                            <div class="d-flex align-items-center mb-1">
                                <div class="avatar bg-light text-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fas fa-user fa-sm"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $order->recipient_name ?? $order->user->name }}</span>
                            </div>
                            
                            <div class="small text-muted ms-5" style="line-height: 1.4;">
                                {{ $order->address }}<br>
                                {{ $order->city }}, {{ $order->postal_code }}
                            </div>

                            <div class="small text-secondary ms-5 mt-1">
                                <i class="fas fa-phone-alt fa-xs me-1"></i> {{ $order->phone }}
                            </div>
                        </td>

                        <td class="fw-bold text-dark">
                            Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                        </td>

                        <td>
                            @php
                                $statusClass = 'badge-soft-secondary';
                                $statusText = $order->status;
                                
                                if($order->status == 'waiting_payment') {
                                    $statusClass = 'badge-soft-warning';
                                    $statusText = 'Belum Bayar';
                                } elseif($order->status == 'paid') {
                                    $statusClass = 'badge-soft-info';
                                    $statusText = 'Sudah Bayar';
                                } elseif($order->status == 'packed') {
                                    $statusClass = 'badge-soft-primary';
                                    $statusText = 'Dikemas';
                                } elseif($order->status == 'shipped') {
                                    $statusClass = 'badge-soft-primary';
                                    $statusText = 'Dikirim';
                                } elseif($order->status == 'completed') {
                                    $statusClass = 'badge-soft-success';
                                    $statusText = 'Selesai';
                                } elseif($order->status == 'cancelled') {
                                    $statusClass = 'badge-soft-danger';
                                    $statusText = 'Batal';
                                }
                            @endphp
                            <span class="badge {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </td>

                        <td class="pe-4">
                            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="input-group">
                                    <select name="status" class="form-select form-select-sm shadow-none bg-light border-0">
                                        <option value="waiting_payment" {{ $order->status == 'waiting_payment' ? 'selected' : '' }}>Belum Bayar</option>
                                        <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                                        <option value="packed" {{ $order->status == 'packed' ? 'selected' : '' }}>Dikemas</option>
                                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batalkan</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary btn-update shadow-sm">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </form>
                            
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-none small text-muted mt-2 d-inline-block hover-underline">
                                <i class="fas fa-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>    
            </table>
        </div>
        
        <div class="d-flex justify-content-end p-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection