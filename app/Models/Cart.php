<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // 1. Paksa nama tabel jadi 'cart' (karena di migration kamu namanya 'cart' bukan 'carts')
    protected $table = 'cart';

    // 2. Isi kolom yang boleh diinput (harus sesuai tabel migration kamu)
    protected $fillable = [
        'user_id', 
        'product_id', 
        'jumlah', 
        'harga'
    ];

    // 3. Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 4. Relasi ke Product (PENTING: Biar bisa ambil nama/gambar produk di view)
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}