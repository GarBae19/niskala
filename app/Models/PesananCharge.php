<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananCharge extends Model
{
    protected $fillable = ['pesanan_id', 'order_code', 'gross_amount', 'discount_amount', 'voucher_id'];
}