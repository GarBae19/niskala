<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id'];
    protected $table = 'products';

    protected $casts = [
        'price'  => 'integer',
        'diskon' => 'integer',
    ];

    /** Batas bawah tagihan (Midtrans menolak 0). */
    public const MIN_PAYABLE = 1000;

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }

    /** Satu-satunya sumber harga jual setelah diskon produk. */
    public function getFinalPriceAttribute(): int
    {
        $price = (int) $this->price;
        $floor = min($price, self::MIN_PAYABLE); // data lama dengan price < 1000 tidak dinaikkan

        return max($floor, $price - (int) $this->diskon);
    }

    public function getProductDiscountAttribute(): int
    {
        return (int) $this->price - $this->final_price;
    }
}
