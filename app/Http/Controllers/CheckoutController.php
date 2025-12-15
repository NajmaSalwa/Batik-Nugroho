<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product; // Tambahan penting
use App\Models\ProductVariant; // Tambahan penting jika pakai varian

class CheckoutController extends Controller
{
    // --- 1. HALAMAN CHECKOUT (Form) ---
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('keranjang')->with('error', 'Keranjang Anda kosong.');
        }
        return view('checkout', compact('cart'));
    }

    // --- 2. FUNGSI BELI SEKARANG (Yang tadi Error) ---
    public function buyNow(Request $request, $id)
    {
        // 1. Ambil Data Produk
        $product = Product::findOrFail($id);
        
        // 2. Ambil Input dari URL (Query String)
        $quantity = $request->query('quantity', 1);
        $variantId = $request->query('variant_id');

        // 3. Siapkan Data Cart
        $cart = session()->get('cart', []);

        // Buat Kunci Unik (ID Produk + ID Varian)
        $cartKey = $variantId ? $id . '-' . $variantId : $id;

        // 4. Cek Detail Varian (Untuk mendapatkan nama Warna & Ukuran)
        $color = '-';
        $size = '-';

        if ($variantId) {
            $variant = ProductVariant::find($variantId);
            if ($variant) {
                $color = $variant->color;
                $size = $variant->size;
            }
        }

        // 5. Masukkan ke Session Cart
        // Kita timpa atau update item ini di keranjang
        $cart[$cartKey] = [
            "product_id" => $product->id,
            "name"       => $product->name,
            "quantity"   => $quantity,
            "price"      => $product->price,
            "image"      => $product->image,
            "variant_id" => $variantId,
            "color"      => $color, // Penting untuk disimpan di database nanti
            "size"       => $size   // Penting untuk disimpan di database nanti
        ];

        session()->put('cart', $cart);

        // 6. Langsung Redirect ke Halaman Checkout
        return redirect()->route('checkout');
    }

    // --- 3. PROSES SIMPAN ORDER (Logic kamu) ---
    public function process(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name'        => 'required|string|max:255',
            'phone'       => 'required|string|max:20',
            'email'       => 'required|email|max:255',
            'address'     => 'required|string',
            'district'    => 'required|string|max:100',
            'village'     => 'required|string|max:100',
            'city'        => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
        ]);

        // 2. Ambil data cart dari SESSION
        $cartSession = session('cart', []);
        if (empty($cartSession)) {
            return redirect()->route('keranjang')->with('error', 'Keranjang kamu masih kosong!');
        }

        // 3. Hitung total
        $total = 0;
        foreach ($cartSession as $item) {
            $total += $item['quantity'] * $item['price'];
        }

        $shipping = 20000;
        $grandTotal = $total + $shipping;

        // 4. Generate nomor order
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());

        // 5. Simpan ke Tabel ORDERS
        $order = Order::create([
            'user_id'        => Auth::id(),
            'order_number'   => $orderNumber,
            'recipient_name' => $request->name,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'address'        => $request->address,
            'district'       => $request->district,
            'village'        => $request->village,
            'city'           => $request->city,
            'postal_code'    => $request->postal_code,
            
            'total'          => $total,
            'shipping_cost'  => $shipping,
            'grand_total'    => $grandTotal,
            'status'         => 'waiting_payment',
            'payment_status' => 'pending',
        ]);

        // 6. Simpan item ke Tabel ORDER_ITEMS
        foreach ($cartSession as $item) {
            // Pastikan key color/size ada (handle jika null)
            $color = isset($item['color']) ? $item['color'] : '-';
            $size  = isset($item['size']) ? $item['size'] : '-';

            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'product_name' => $item['name'],
                'image'        => $item['image'],
                'quantity'     => $item['quantity'],
                'price'        => $item['price'],
                'color'        => ($color !== '-') ? $color : null,
                'size'         => ($size !== '-') ? $size : null,
            ]);
        }

        // 7. Hapus SESSION cart
        session()->forget('cart');

        // 8. Redirect
        return redirect()->route('payment.show', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    // --- 4. HALAMAN PEMBAYARAN ---
    public function payment($order_number)
    {
        $order = Order::where('order_number', $order_number)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();
        return view('payment', compact('order'));
    }
}