@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')

{{-- Style Khusus Halaman Ini --}}
<style>
    .card { border: none; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; padding: 20px; }
    .btn-back { transition: 0.3s; border-radius: 50px; padding: 8px 20px; }
    .btn-back:hover { background-color: #e2e6ea; color: #333; }
    .info-label { color: #888; font-size: 0.85rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
    .info-value { color: #333; font-weight: 600; font-size: 1rem; }
    .table thead th { font-weight: 600; color: #777; font-size: 0.9rem; }
</style>

<div class="container-fluid pb-5">
    
    {{-- Header & Tombol Kembali --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800 mb-0">Detail Pesanan</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-back text-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        {{-- KOLOM KIRI: STATUS & PENGIRIMAN --}}
        <div class="col-lg-4">
            
            {{-- CARD 1: Update Status --}}
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Status Pesanan</h6>
                    @php
                        $color = 'secondary';
                        if($order->status == 'paid') $color = 'info';
                        if($order->status == 'packed') $color = 'primary';
                        if($order->status == 'completed') $color = 'success';
                        if($order->status == 'waiting_payment') $color = 'warning';
                        if($order->status == 'cancelled') $color = 'danger';
                    @endphp
                    <span class="badge bg-{{ $color }} px-3 py-2 rounded-pill">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label class="info-label mb-2">Ubah Status</label>
                        <div class="input-group">
                            <select name="status" class="form-select bg-light border-0">
                                <option value="waiting_payment" {{ $order->status == 'waiting_payment' ? 'selected' : '' }}>Belum Bayar</option>
                                <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                                <option value="packed" {{ $order->status == 'packed' ? 'selected' : '' }}>Dikemas</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batalkan</option>
                            </select>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- CARD 2: Info Pengiriman --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Info Pengiriman</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="info-label mb-1">Penerima</div>
                        <div class="info-value">{{ $order->recipient_name ?? $order->user->name }}</div>
                        <div class="text-muted small">{{ $order->email }}</div>
                    </div>

                    <div class="mb-4">
                        <div class="info-label mb-1">Kontak</div>
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-2 text-primary">
                                <i class="fas fa-phone fa-sm"></i>
                            </div>
                            <span class="fw-bold">{{ $order->phone }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="info-label mb-1">Alamat Tujuan</div>
                        <div class="p-3 bg-light rounded-3 border border-light">
                            {{ $order->address }}<br>
                            {{ $order->village }}, {{ $order->district }}<br>
                            <strong class="text-dark">{{ $order->city }}</strong> - {{ $order->postal_code }}
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN: TABEL PRODUK --}}
        <div class="col-lg-8">
            <div class="card mb-4 h-100">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Rincian Barang</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Produk</th>
                                    <th class="py-3">Harga</th>
                                    <th class="py-3 text-center">Qty</th>
                                    <th class="py-3 pe-4 text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            @if($item->image)
                                                <img src="{{ Storage::url($item->image) }}" class="rounded-3 shadow-sm me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="rounded-3 bg-secondary d-flex align-items-center justify-content-center text-white me-3" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">{{ $item->product_name }}</div>
                                                @if($item->color || $item->size)
                                                    <small class="text-muted bg-light px-2 py-1 rounded">
                                                        {{ $item->color }} / {{ $item->size }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end pe-4 fw-bold text-dark">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot style="border-top: 2px solid #f0f0f0;">
                                <tr>
                                    <td colspan="3" class="text-end py-3 text-muted">Total Belanja</td>
                                    <td class="text-end pe-4 py-3 fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end py-2 text-muted">Ongkos Kirim</td>
                                    <td class="text-end pe-4 py-2 fw-bold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-light">
                                    <td colspan="3" class="text-end py-4 h5 mb-0 text-primary fw-bold">TOTAL DIBAYAR</td>
                                    <td class="text-end pe-4 py-4 h4 mb-0 text-primary fw-bold">
                                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 1500
    });
</script>
@endif

@endsection