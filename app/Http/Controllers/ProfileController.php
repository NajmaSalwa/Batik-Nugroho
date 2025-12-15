<?php

namespace App\Http\Controllers;

use App\Models\Order; // Jika Anda punya model Order
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman Account (default).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $orderCount = Order::where('user_id', $user->id)->count();
        $addressCount = $user->addresses()->count(); // Jika Anda punya relasi ke alamat

        return view('profile.account', compact('user', 'orderCount', 'addressCount'));
    }

    /**
     * Menampilkan halaman Pesanan.
     */
    public function orders(Request $request): View
    {
        $user = Auth::user();
        $orders = $user->orders()->latest()->paginate(5);

        return view('profile.orders', compact('user', 'orders'));
    }

    /**
     * Menampilkan halaman Alamat.
     */
    public function addresses(Request $request): View
    {
        $user = Auth::user();
        $addresses = $user->addresses()->get(); // Jika Anda punya model Address

        return view('profile.addresses', compact('user', 'addresses'));
    }

    /**
     * Menampilkan halaman Edit Profil.
     */
    public function editProfile(Request $request): View
    {
        $user = Auth::user();

        return view('profile.edit-profile', compact('user'));
    }

    /**
     * Update Profil (nama & email).
     */
    public function updateProfile(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update Password (sudah ada di Breeze).
     */

    /**
     * Delete Account (sudah ada di Breeze).
     */
}