<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentIssue extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'payload'     => 'array',
        'resolved_at' => 'datetime',
    ];

    public const TYPES = [
        'double_payment'  => 'Pembayaran ganda (perlu refund)',
        'amount_mismatch' => 'Nominal tidak sesuai',
        'unknown_order'   => 'Order tidak dikenal',
        'status_ignored'  => 'Notifikasi diabaikan',
        'cancel_paid'     => 'Pesanan batal tapi dibayar',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Catat masalah + tetap kirim ke log. Idempoten: webhook yang di-retry Midtrans
     * tidak membuat baris ganda selama masalah yang sama masih open.
     * Tidak pernah melempar exception supaya webhook tidak ikut gagal.
     */
    public static function record(
        string $type,
        string $message,
        ?int $pesananId = null,
        ?string $orderCode = null,
        ?string $transactionId = null,
        ?array $payload = null
    ): ?self {
        report(new \Exception("[{$type}] {$message}"));

        try {
            if ($payload) {
                unset($payload['signature_key']);
            }

            return static::firstOrCreate(
                [
                    'type'           => $type,
                    'order_code'     => $orderCode,
                    'transaction_id' => $transactionId,
                    'status'         => 'open',
                ],
                [
                    'pesanan_id' => $pesananId,
                    'message'    => $message,
                    'payload'    => $payload,
                ]
            );
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}