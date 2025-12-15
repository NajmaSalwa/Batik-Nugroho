<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $variantId = $request->input('variant_id');
        $quantity  = $request->input('quantity', 1);

        $cart = session('cart', []);
        // KUNCI PENTING: Ini cara kamu membuat kunci unik di session
        $key  = $product->id . ($variantId ? "_v{$variantId}" : '');

        $variant = $variantId ? $product->variants->find($variantId) : null;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                // Kita simpan key-nya juga agar mudah diakses di view untuk update/delete
                'key'        => $key, 
                'product_id' => $product->id,
                'name'       => $product->name,
                'price'      => $product->price,
                'image'      => $product->image,
                'color'      => $variant?->color ?? '-',
                'size'       => $variant?->size ?? '-',
                'variant_id' => $variantId,
                'quantity'   => $quantity,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('keranjang')
            ->with('success', 'Berhasil ditambahkan ke keranjang!');
    }

    // PERBAIKAN DI SINI: Parameter diubah dari $product menjadi $cartKey
    // Karena di session, kita pakainya kunci (contoh: "12_v5"), bukan objek Product
    public function update(Request $request, $cartKey)
    {
        // 1. Validasi input quantity agar minimal 1 dan harus angka
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // 2. Ambil data session cart saat ini
        $cart = session('cart', []);

        // 3. Cek apakah kunci (key) produk tersebut ada di session
        if (isset($cart[$cartKey])) {
            // Update quantity-nya dengan nilai baru dari input
            $cart[$cartKey]['quantity'] = $request->quantity;

            // Simpan kembali array yang sudah diupdate ke session
            session(['cart' => $cart]);

            return redirect()->back()->with('success', 'Jumlah produk berhasil diubah!');
        }

        // Jika key tidak ditemukan (misal user iseng ubah URL)
        return redirect()->back()->with('error', 'Produk tidak ditemukan di keranjang.');
    }

    // PERBAIKAN DI SINI: Parameter diubah menjadi $cartKey juga
    public function remove($cartKey)
    {
        $cart = session('cart', []);

        if (isset($cart[$cartKey])) {
            // Hapus item dari array session berdasarkan kuncinya
            unset($cart[$cartKey]);

            // Simpan lagi array yang sudah dikurangi ke session
            session(['cart' => $cart]);

            return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan.');
    }
}