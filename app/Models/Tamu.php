<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tamu extends Model
{
    /** Panjang kolom slug di database (lihat migrasi create_tamus_table). */
    public const SLUG_MAX_LENGTH = 60;

    /** Panjang bagian slug dari nama; sisanya untuk "-" + 5 karakter acak. */
    protected const SLUG_BASE_MAX_LENGTH = 50;

    protected $fillable = ['pesanan_id', 'nama', 'slug', 'opened_at'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Tamu $tamu) {
            if (empty($tamu->slug)) {
                $tamu->slug = static::generateUniqueSlug($tamu->nama);
            }
        });
    }

    public static function generateUniqueSlug(string $nama): string
    {
        // Str::slug(..., max) tidak ada, jadi dipotong manual lalu bersihkan "-" di ujung
        $base = Str::slug($nama);
        $base = rtrim(mb_substr($base, 0, static::SLUG_BASE_MAX_LENGTH), '-');
        $base = $base !== '' ? $base : 'tamu';

        do {
            $slug = $base . '-' . Str::lower(Str::random(5));
        } while (static::where('slug', $slug)->exists());

        return $slug;
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}