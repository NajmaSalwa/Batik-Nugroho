<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan.
     */
    public function index()
    {
        // Ambil data order, relasi dengan user, urutkan dari yang terbaru
        // Paginate 10 data per halaman
        $orders = Order::with('user')->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan tertentu.
     * (Barang apa yang dibeli, alamat, total harga, dll)
     */
    public function show($id)
    {
        // Ambil order berdasarkan ID
        // Muat relasi 'user' (pembeli) dan 'items.product' (barang yang dibeli)
        // Pastikan di model Order kamu sudah ada relasi public function items()
        $order = Order::with(['user', 'items.product'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Mengubah status pesanan (Logika Manual Admin).
     */
   // app/Http/Controllers/Admin/OrderController.php

public function update(Request $request, $id)
{
    // 1. Validasi input status (tambahkan waiting_payment, packed, dll)
    $request->validate([
        'status' => 'required|in:waiting_payment,paid,packed,shipped,completed,cancelled'
    ]);

    // 2. Ambil data order
    $order = Order::findOrFail($id);

    // 3. Update status
    $order->status = $request->status;
    
    // Jika status diubah jadi paid, update juga payment_status (opsional)
    if($request->status == 'paid') {
        $order->payment_status = 'paid';
    }

    $order->save();

    return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
}
    /**
     * Menghapus pesanan (Jika diperlukan).
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}