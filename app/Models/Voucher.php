<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'starts_at'  => 'datetime',
        'expires_at' => 'datetime',
        'is_active'  => 'boolean',
    ];

    public static function normalize(string $code): string
    {
        return strtoupper(trim($code));
    }

    public function validationError(int $price): ?string
    {
        if (!$this->is_active) return 'Voucher tidak aktif.';
        if ($this->starts_at && now()->lt($this->starts_at)) return 'Voucher belum berlaku.';
        if ($this->expires_at && now()->gt($this->expires_at)) return 'Voucher sudah kedaluwarsa.';
        if (!is_null($this->quota) && $this->used_count >= $this->quota) return 'Kuota voucher sudah habis.';
        if ($price < $this->min_purchase) {
            return 'Minimal pembelian Rp ' . number_format($this->min_purchase, 0, ',', '.') . '.';
        }
        return null;
    }

    public function calculateDiscount(int $price): int
    {
        $discount = $this->type === 'percent'
            ? (int) floor($price * $this->value / 100)
            : (int) $this->value;

        if ($this->type === 'percent' && $this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }

        // total akhir minimal Rp 1.000 (Midtrans tidak menerima 0)
        return max(0, min($discount, $price - 1000));
    }
}
