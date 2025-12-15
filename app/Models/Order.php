<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Menentukan kolom mana saja yang boleh diisi secara massal (create/update).
     * Ini penting agar data 'grand_total' dll tersimpan dengan benar.
     */
    protected $fillable = [
        'user_id',
        'order_number',
        
        // Data Penerima
        'recipient_name',
        'phone',
        'email',
        
        // Alamat Lengkap
        'address',
        'district',
        'village',
        'city',
        'postal_code',
        
        // Keuangan (Penting untuk perhitungan Admin)
        'total',
        'shipping_cost',
        'grand_total', // <--- Pastikan ini ada agar tidak Rp 0
        
        // Status
        'status',
        'payment_status',
        'snap_token', // Persiapan jika nanti pakai Midtrans
    ];

    /**
     * Relasi ke User (Pembeli)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Item Produk (Detail Pesanan)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}