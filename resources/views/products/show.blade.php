{{-- resources/views/products/show.blade.php --}}

@extends('layouts.app')

@section('title', $product->name . ' - Batik Nugroho')

@section('content')

{{-- CSS KHUSUS HALAMAN INI (Agar warna langsung coklat tanpa pusing cache) --}}
<style>
    .btn-brown {
        background-color: #8B4513 !important; /* Coklat Kayu */
        border-color: #8B4513 !important;
        color: white !important;
    }
    .btn-brown:hover {
        background-color: #5e2f0d !important;
        border-color: #5e2f0d !important;
    }
    .btn-outline-brown {
        color: #8B4513 !important;
        border-color: #8B4513 !important;
        background-color: transparent !important;
    }
    .btn-outline-brown:hover, .btn-outline-brown.active {
        background-color: #8B4513 !important;
        color: white !important;
    }
    /* Disable style */
    .btn-disabled {
        opacity: 0.5 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }
</style>

<div class="min-vh-100" style="background-color: #F9F8F6; padding: 80px 0;">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-6 text-center">
                <div class="border rounded-4 shadow-sm bg-white p-4" style="max-width: 580px; margin: 0 auto;">
                    <img src="{{ Storage::url($product->image) }}"
                         class="img-fluid rounded-4"
                         style="max-height: 580px; object-fit: cover;"
                         alt="{{ $product->name }}">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white rounded-4 shadow-sm p-5 h-100 d-flex flex-column">

                    <h1 class="fw-bold text-dark mb-2">{{ $product->name }}</h1>
                    <p class="fs-3 fw-bold" style="color: #8B4513;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <div class="text-muted mb-4 flex-grow-1">
                        {!! nl2br(e($product->description)) !!}
                    </div>

                    @if($product->variants->count() > 0)
                        <div class="mb-4">
                            <strong style="color: #8B4513;" class="d-block mb-3">Pilih Warna & Ukuran:</strong>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach($product->variants as $variant)
                                    <button type="button"
                                            class="btn variant-btn px-4 py-3 rounded-3 border btn-outline-brown"
                                            data-id="{{ $variant->id }}"
                                            data-stock="{{ $variant->stock }}">
                                            {{ $variant->color }} / {{ $variant->size }}
                                    </button>
                                @endforeach
                            </div>
                            <small class="text-muted d-block mt-3">
                                Stok: <span id="stockDisplay">-</span>
                            </small>
                        </div>
                    @else
                        <div id="stockDisplay" style="display:none;">999</div>
                    @endif

                    <div class="d-flex align-items-center gap-4 mb-5">
                        <strong style="color: #8B4513;">Jumlah:</strong>
                        <div class="d-flex align-items-center border rounded-3 overflow-hidden">
                            <button type="button" class="btn btn-light px-4 py-2 border-0 rounded-0" onclick="updateQty(-1)">-</button>
                            
                            <input type="text" id="viewQty" class="form-control border-0 text-center bg-white fw-bold" 
                                   value="1" style="width: 50px;" readonly>
                            
                            <button type="button" class="btn btn-light px-4 py-2 border-0 rounded-0" onclick="updateQty(1)">+</button>
                        </div>
                    </div>

                    <div class="mt-auto d-flex gap-3">
                        
                        <form method="POST" action="{{ route('keranjang.add', $product) }}" class="w-50">
                            @csrf
                            <input type="hidden" name="variant_id" id="inputVariantId">
                            <input type="hidden" name="quantity" id="inputQuantity" value="1">
                            
                            <button type="submit" id="btnKeranjang" class="btn btn-outline-brown w-100 py-3 fw-bold rounded-3 btn-disabled">
                                <i class="bi bi-cart-plus me-1"></i> Keranjang
                            </button>
                        </form>

                        <a href="#" id="btnBeli" class="btn btn-brown w-50 py-3 fw-bold rounded-3 d-flex align-items-center justify-content-center btn-disabled">
                            <i class="bi bi-bag-check me-1"></i> Beli Sekarang
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT LOGIKA --}}
<script>
    // Variabel Global
    let currentQty = 1;
    let currentStock = 0;
    let selectedVariantId = null;
    const hasVariants = {{ $product->variants->count() > 0 ? 'true' : 'false' }};

    // Elemen DOM
    const elStockDisplay = document.getElementById('stockDisplay');
    const elViewQty = document.getElementById('viewQty');
    const elInputQty = document.getElementById('inputQuantity');
    const elInputVariant = document.getElementById('inputVariantId');
    const elBtnKeranjang = document.getElementById('btnKeranjang');
    const elBtnBeli = document.getElementById('btnBeli');
    const elVariantBtns = document.querySelectorAll('.variant-btn');

    // 1. Fungsi Update Jumlah (+/-)
    function updateQty(change) {
        // Cek dulu apakah varian sudah dipilih (jika produk punya varian)
        if (hasVariants && !selectedVariantId) {
            alert("Pilih warna/ukuran terlebih dahulu!");
            return;
        }

        let newQty = currentQty + change;

        // Validasi Minimal 1 dan Maksimal Stok
        if (newQty < 1) newQty = 1;
        if (newQty > currentStock) {
            alert("Stok maksimal hanya " + currentStock);
            newQty = currentStock;
        }

        // Simpan & Update Tampilan
        currentQty = newQty;
        elViewQty.value = currentQty;
        elInputQty.value = currentQty;
        
        updateLinkBeli();
    }

    // 2. Event Listener Klik Varian
    elVariantBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Reset Tampilan Tombol Lain
            elVariantBtns.forEach(b => {
                b.classList.remove('active', 'btn-brown', 'text-white');
                b.classList.add('btn-outline-brown');
            });

            // Aktifkan Tombol Ini
            this.classList.remove('btn-outline-brown');
            this.classList.add('active', 'btn-brown', 'text-white');

            // Ambil Data dari Tombol
            selectedVariantId = this.getAttribute('data-id');
            currentStock = parseInt(this.getAttribute('data-stock'));

            // Update UI Stok
            elStockDisplay.innerText = currentStock + ' pcs';
            
            // Masukkan ke Input Hidden Form
            elInputVariant.value = selectedVariantId;

            // Reset Qty ke 1 setiap ganti varian
            currentQty = 1;
            elViewQty.value = 1;
            elInputQty.value = 1;

            // Aktifkan Tombol Aksi
            enableButtons();
            updateLinkBeli();
        });
    });

    // 3. Fungsi Aktifkan Tombol
    function enableButtons() {
        elBtnKeranjang.classList.remove('btn-disabled');
        elBtnBeli.classList.remove('btn-disabled');
    }

    // 4. Update Link "Beli Sekarang"
    function updateLinkBeli() {
        if (!selectedVariantId && hasVariants) return;
        
        // Buat URL Checkout Langsung
        let baseUrl = "{{ route('beli-sekarang', $product) }}"; // Pastikan route ini ada
        let finalUrl = `${baseUrl}?quantity=${currentQty}`;
        
        if (selectedVariantId) {
            finalUrl += `&variant_id=${selectedVariantId}`;
        }
        
        elBtnBeli.href = finalUrl;
    }

    // 5. Inisialisasi Halaman
    document.addEventListener('DOMContentLoaded', () => {
        if (!hasVariants) {
            // Jika produk tidak punya varian (Simple Product)
            currentStock = 999; // Default stok banyak
            selectedVariantId = 'simple'; // Dummy ID
            enableButtons();
            updateLinkBeli();
        } 
    });
</script>
@endsection