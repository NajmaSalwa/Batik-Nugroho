<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Admin\AdminProductController;


// Halaman umum
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('produk');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('produk.detail');
Route::get('/about', fn() => view('about'))->name('about');

// Halaman checkout sukses
Route::view('/checkout/success', 'checkout-success')->name('checkout.success');

// ===========================
//       LOGIN REQUIRED
// ===========================
Route::middleware('auth')->group(function () {

    // Keranjang
    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('keranjang.add');
    Route::put('/keranjang/update/{cartKey}', [CartController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/hapus/{cartKey}', [CartController::class, 'remove'])->name('keranjang.remove');

    // Checkout (halaman + proses)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');

    // Beli Sekarang
    Route::get('/beli-sekarang/{product}', [CheckoutController::class, 'buyNow'])->name('beli-sekarang');

    // Halaman pembayaran
    Route::get('/payment/{order_number}', [CheckoutController::class, 'payment'])
        ->name('payment.show');

    // Akun + Riwayat Pesanan
    Route::get('/account', [HomeController::class, 'account'])->name('account');
    Route::get('/account/orders', [OrderController::class, 'userOrders'])->name('account.orders');

    // ===========================
    // PROFILE ROUTES
    // ===========================
    // (Grup middleware 'auth' tambahan di sini sudah dihapus karena tidak perlu)

    // PERBAIKAN DISINI: Hanya gunakan satu definisi untuk halaman utama profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    Route::get('/profile/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/profile/addresses', [ProfileController::class, 'addresses'])->name('profile.addresses');
    Route::get('/profile/edit', [ProfileController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'updateProfile'])->name('profile.update');
});

// ===========================
//       ADMIN PANEL
// ===========================
   Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Manajemen Produk
    Route::resource('products', \App\Http\Controllers\Admin\AdminProductController::class)->except(['show']);
    Route::post('products/delete-multiple', [AdminProductController::class, 'destroyMultiple'])
        ->name('products.destroy_multiple');
    // --- BAGIAN ORDER YANG KAMU UBAH (SUDAH BENAR) ---
    
    // 1. Melihat daftar pesanan
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])
        ->name('orders.index'); // Nama route jadi: admin.orders.index

    // 2. Update status pesanan (PUT)
   
    // Pastikan di form HTML nanti method-nya POST dengan @method('PUT')

    Route::get('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');

    // 3. Update status pesanan (Update)
    Route::put('/orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'update'])->name('orders.update');
});

require __DIR__.'/auth.php';