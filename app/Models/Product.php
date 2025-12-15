<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Hanya cantumkan kolom yang benar-benar ada di tabel `products`
    protected $fillable = [
        'name',
        'category',
        'price',
        'image',
        'description',
        'status', // <-- ini masih ada
        // 'stock', 'color_options', 'size_options' --> HAPUS, karena sudah di tabel product_variants
    ];

    // Hanya aktifkan cast jika kolom tersebut masih ada di tabel
    // protected $casts = [
    //     'color_options' => 'array',
    //     'size_options' => 'array',
    // ];

    // Relasi ke varian (WAJIB ADA)
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}