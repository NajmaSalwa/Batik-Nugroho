<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller; // <-- Impor Controller utama
use Illuminate\Support\Facades\DB; 
use App\Models\ProductVarian;

class AdminProductController extends Controller // <-- Sekarang aman
{
    /**
     * Display a listing of the resource for ADMIN.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource for ADMIN.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage for ADMIN.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Wanita,Pria,Anak,Lainnya',
            'price' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Draft,Scheduled',
            'variants' => 'required|array|min:1',
            'variants.*.color' => 'required|string',
            'variants.*.size' => 'required|string',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        $product = Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $imagePath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        // Simpan varian
        foreach ($request->variants as $variant) {
            $product->variants()->create([
                'color' => $variant['color'],
                'size' => $variant['size'],
                'stock' => $variant['stock'],
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource for ADMIN.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource for ADMIN.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage for ADMIN.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Wanita,Pria,Anak,Lainnya',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Draft,Scheduled',
            'variants' => 'required|array|min:1',
            'variants.*.color' => 'required|string',
            'variants.*.size' => 'required|string',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $imagePath,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        // Hapus semua varian lama
        $product->variants()->delete();

        // Simpan varian baru
        foreach ($request->variants as $variant) {
            $product->variants()->create([
                'color' => $variant['color'],
                'size' => $variant['size'],
                'stock' => $variant['stock'],
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage for ADMIN.
     */
    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
    public function destroyMultiple(Request $request)
{
    $productIds = $request->input('product_ids');

    if (empty($productIds)) {
        return redirect()->back()->with('error', 'Tidak ada produk yang dipilih untuk dihapus.');
    }

    // Menggunakan DB::transaction untuk memastikan jika ada satu penghapusan gagal, semua dibatalkan
    \Illuminate\Support\Facades\DB::beginTransaction();

    try {
        $productsToDelete = Product::whereIn('id', $productIds)->get();
        $count = 0;

        foreach ($productsToDelete as $product) {
            
            // 1. Hapus SEMUA RELASI Anak (Varian) TERLEBIH DAHULU
            // Ini akan mengatasi Foreign Key Constraint dari tabel 'product_variants'
            $product->variants()->forceDelete();

            // 2. Hapus Gambar (Optional, tapi bagus untuk housekeeping)
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            // 3. Hapus Data Produk Utama secara permanen
            // Karena Model tidak Soft Delete, kita gunakan forceDelete() untuk memastikan.
            $product->forceDelete(); 

            $count++;
        }

        \Illuminate\Support\Facades\DB::commit();

        return redirect()->route('admin.products.index')
                         ->with('success', "$count produk berhasil dihapus.");

    } catch (\Exception $e) {
        \Illuminate\Support\Facades\DB::rollBack();
        
        // Cek log error untuk pesan yang lebih detail, tapi kita tampilkan error generik.
        \Illuminate\Support\Facades\Log::error("Delete Multiple Failed: " . $e->getMessage()); 
        
        return redirect()->back()->with('error', 'Gagal menghapus produk karena masalah di database (Foreign Key Constraint atau relasi lain).');
    }
}
}