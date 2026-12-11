<?php
// app/Models/Pesanan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Pesanan extends Model
{
    // protected $fillable = ['user_id', 'product_id', 'data', 'status'];
    protected $fillable = ['user_id', 'product_id', 'data', 'status', 'voucher_id', 'voucher_code', 'discount_amount', 'date_changes'];

    protected $casts = [
        'data'          => 'array',
        'snap_token_at' => 'datetime',
        'paid_at'       => 'datetime',
    ];

    public const EVENT_TZ = 'Asia/Jakarta';

    public const MAX_DATE_CHANGES = 2;
    public const ACTIVE_MONTHS_AFTER_EVENT = 2;
    /** Tanggal acara maksimal N bulan ke depan (dari sekarang; untuk pesanan paid dari tanggal bayar). */
    public const MAX_EVENT_MONTHS_AHEAD = 12;


    protected $table = 'pesanans';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class)->latest();
    }
    public function tamus()
    {
        return $this->hasMany(Tamu::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public static function parseEventDate(?array $data): ?Carbon
    {
        $data = $data ?? [];
        $raw  = $data['tanggal_akad_iso'] ?? $data['tanggal_resepsi_iso'] ?? null;

        if (! $raw) {
            return null;
        }

        try {
            return Carbon::parse($raw, self::EVENT_TZ);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function eventDate(): ?Carbon
    {
        return self::parseEventDate($this->data);
    }

    /**
     * Apakah pesanan ini menghalangi pembelian ulang produk yang sama?
     * - pending/challenge: selalu menghalangi
     * - paid: menghalangi sampai 1 bulan setelah tanggal acara
     */
    public function blocksRepurchase(): bool
    {
        if (in_array($this->status, ['pending', 'challenge'])) {
            return true;
        }

        if ($this->status !== 'paid') {
            return false;
        }

        // Tanggal acara tidak diketahui: anggap masih aktif
        return ! $this->isActivePeriodOver();
    }

    public static function blockingFor(int $userId, int $productId, ?int $exceptId = null): ?self
    {
        return static::where('user_id', $userId)
            ->where('product_id', $productId)
            ->when($exceptId, fn($q) => $q->where('id', '!=', $exceptId))
            ->whereIn('status', ['pending', 'challenge', 'paid'])
            ->get()
            ->first(fn(self $o) => $o->blocksRepurchase());
    }

    /** Masa berlaku token Snap (harus sama dengan 'expiry' saat membuat transaksi). */
    public const TOKEN_TTL_MINUTES = 24 * 60;

    /** Jeda aman setelah token kedaluwarsa sebelum boleh membuat order_code baru. */
    public const TOKEN_MARGIN_MINUTES = 10;

    /** Kunci lock bersama untuk pay(), cancel(), store(), dan sync command. */
    public static function payLockKey(int $userId, int $productId): string
    {
        return "pay-user-{$userId}-product-{$productId}";
    }

    /** Umur token Snap dalam menit. INF jika belum pernah dibuat. */
    public function tokenAgeMinutes(): float
    {
        return $this->snap_token_at
            ? now()->diffInMinutes($this->snap_token_at, true)
            : INF;
    }

    protected static function booted(): void
    {
        static::creating(function (Pesanan $p) {
            $p->public_token ??= \Illuminate\Support\Str::random(24);
        });
    }
    public function charges()
    {
        return $this->hasMany(PesananCharge::class);
    }

    /** Batas akhir masa aktif: tanggal acara + 2 bulan (sampai akhir hari). */
    public function activeUntil(): ?Carbon
    {
        return $this->eventDate()
            ?->copy()
            ->addMonthsNoOverflow(self::ACTIVE_MONTHS_AFTER_EVENT)
            ->endOfDay();
    }

    public function isActivePeriodOver(): bool
    {
        $until = $this->activeUntil();

        return $until !== null && now()->gt($until);
    }

    public function dateChangesLeft(): int
    {
        return max(0, self::MAX_DATE_CHANGES - (int) $this->date_changes);
    }

    public function eventHasPassed(): bool
    {
        $d = $this->eventDate();

        return $d !== null && now()->gt($d);
    }

    // GANTI method canChangeDate() yang lama
    public function canChangeDate(): bool
    {
        return $this->dateChangesLeft() > 0 && ! $this->eventHasPassed();
    }

    public function dateLockReason(): ?string
    {
        if ($this->eventHasPassed()) {
            return 'Acara sudah berlalu, tanggal tidak dapat diubah lagi.';
        }

        if ($this->dateChangesLeft() <= 0) {
            return 'Batas perubahan tanggal sudah habis.';
        }

        return null;
    }

    /** @return array{0: Carbon, 1: Carbon} [batas awal, batas akhir] tanggal acara yang boleh dipilih */
    public static function eventDateBounds(?self $pesanan = null): array
    {
        $now  = now(self::EVENT_TZ);
        $base = ($pesanan && $pesanan->status === 'paid' && $pesanan->paid_at)
            ? $pesanan->paid_at->copy()->setTimezone(self::EVENT_TZ)
            : $now->copy();

        return [
            $now->copy()->startOfDay(),
            $base->addMonthsNoOverflow(self::MAX_EVENT_MONTHS_AHEAD)->endOfDay(),
        ];
    }
}
