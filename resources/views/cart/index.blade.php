@extends('layouts.app')

@section('title', 'Keranjang Belanja - Batik Nugroho')

@section('content')
<div style="background-color: #F9F8F6; min-height: 100vh; padding: 80px 0;">
    <div class="container">
        <div class="row g-5">
            <!-- Daftar Item -->
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow-sm p-4">
                    <h4 class="fw-bold mb-4">Keranjang Belanja</h4>

                    @if(count($cart) > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="text-muted small">
                                    <tr>
                                        <th width="80"></th>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart as $key => $item)
                                        <tr>
                                            <td>
                                                <img src="{{ Storage::url($item['image']) }}"
                                                     class="rounded-3"
                                                     style="width: 70px; height: 70px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <h6 class="mb-1">{{ $item['name'] }}</h6>
                                                <small class="text-muted">
                                                    {{ $item['color'] }} / {{ $item['size'] }}
                                                </small>
                                            </td>
                                            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <button class="btn btn-sm btn-outline-secondary"
                                                            onclick="updateQty('{{ $key }}', -1)">-</button>
                                                    <input type="number"
                                                           value="{{ $item['quantity'] }}"
                                                           class="form-control form-control-sm mx-2 text-center"
                                                           style="width: 60px;"
                                                           readonly>
                                                    <button class="btn btn-sm btn-outline-secondary"
                                                            onclick="updateQty('{{ $key }}', 1)">+</button>
                                                </div>
                                            </td>
                                            <td class="fw-bold">
                                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <form action="{{ route('keranjang.remove', $key) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Hapus item ini?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-cart-x" style="font-size: 4rem; color: #ddd;"></i>
                            <h5 class="mt-3 text-muted">Keranjang kosong</h5>
                            <a href="{{ route('produk') }}" class="btn btn-brown mt-3">Lihat Produk</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ringkasan -->
            <div class="col-lg-4">
                <div class="bg-white rounded-4 shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold">Ringkasan Belanja</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Harga ({{ count($cart) }} barang)</span>
                        <strong>
                            Rp {{ number_format(collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']), 0, ',', '.') }}
                        </strong>
                    </div>
                    <hr>

                    @auth
                       <a href="{{ route('checkout') }}" class="btn btn-brown w-100 py-3 text-white fw-bold">
    Beli Sekarang
</a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn btn-brown w-100 py-3 rounded-3 fw-bold text-white">
                            Login untuk Checkout
                        </a>
                        <small class="text-muted d-block text-center mt-2">
                            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                        </small>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateQty(key, change) {
    const input = event.target.parentNode.querySelector('input');
    let qty = parseInt(input.value) + change;
    if (qty < 1) qty = 1;

    fetch(`/keranjang/update/${key}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quantity: qty })
    }).then(() => location.reload());
}
</script>
@endsection