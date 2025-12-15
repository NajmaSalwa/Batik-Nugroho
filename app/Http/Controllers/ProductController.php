<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Product::select('category')->distinct()->pluck('category');

        $query = Product::where('status', 'Active');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Hanya urutkan dan paginate — TIDAK FILTER berdasarkan stok
        $products = $query->latest()->paginate(8)->appends($request->query());

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        if ($product->status !== 'Active') {
            abort(404);
        }
        return view('products.show', compact('product'));
    }
}