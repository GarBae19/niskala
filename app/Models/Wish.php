<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    protected $fillable = ['pesanan_id', 'nama', 'kehadiran', 'pesan'];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}