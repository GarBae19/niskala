<?php

namespace App\Services;

use App\Models\Pesanan;
use App\Models\Voucher;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use App\Models\PesananCharge;   // <-- tambahkan
use App\Models\PaymentIssue;
use App\Notifications\PaymentStatusNotification;

class MidtransService
{
    protected Client $client; // Snap (app.*)
    protected Client $api;    // Core API: status & cancel (api.*)
    protected string $serverKey;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey    = (string) config('services.midtrans.server_key');
        $this->isProduction = (bool) config('services.midtrans.is_production');

        $headers = [
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
        ];

        $this->client = new Client([
            'base_uri' => $this->isProduction
                ? 'https://app.midtrans.com'
                : 'https://app.sandbox.midtrans.com',
            'headers'  => $headers,
            'timeout'  => 20,
        ]);

        $this->api = new Client([
            'base_uri'    => $this->isProduction
                ? 'https://api.midtrans.com'
                : 'https://api.sandbox.midtrans.com',
            'headers'     => $headers,
            'timeout'     => 15,
            'http_errors' => false, // Midtrans membalas error di body (status_code)
        ]);
    }

    public function createSnapTransaction(array $payload): array
    {
        $response = $this->client->post('/snap/v1/transactions', ['json' => $payload]);

        return json_decode((string) $response->getBody(), true) ?? [];
    }

    /**
     * Ambil status transaksi langsung dari Midtrans.
     * Jika transaksi belum pernah di-charge, body berisi status_code "404".
     * Melempar exception jika Midtrans tidak bisa dihubungi.
     */
    public function getStatus(string $orderId): array
    {
        $response = $this->api->get('/v2/' . rawurlencode($orderId) . '/status');

        return json_decode((string) $response->getBody(), true) ?? [];
    }

    /**
     * Batalkan transaksi yang masih pending di Midtrans.
     */
    public function cancelTransaction(string $orderId): array
    {
        $response = $this->api->post('/v2/' . rawurlencode($orderId) . '/cancel');

        return json_decode((string) $response->getBody(), true) ?? [];
    }

    public function isValidSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function isAmountValid(int $expectedAmount, string $receivedGrossAmount): bool
    {
        return $expectedAmount === (int) round((float) $receivedGrossAmount);
    }

    protected function resolveStatus(array $payload, string $current): string
    {
        $ts = $payload['transaction_status'] ?? null;
        $fs = $payload['fraud_status'] ?? null;

        return match (true) {
            $ts === 'capture' && $fs === 'accept'    => 'paid',
            $ts === 'capture' && $fs === 'challenge' => 'challenge',
            $ts === 'capture'                        => 'pending',
            $ts === 'settlement'                     => 'paid',
            $ts === 'pending'                        => 'pending',
            $ts === 'authorize'                      => 'pending',
            $ts === 'expire'                         => 'expired',
            $ts === 'refund'                         => 'refunded',
            $ts === 'partial_refund'                 => 'partially_refunded',
            in_array($ts, ['cancel', 'deny', 'failure']) => 'failed',
            default                                  => $current,
        };
    }

    /**
     * Satu-satunya tempat status pesanan diubah berdasarkan data Midtrans
     * (dipakai webhook, sync command, pay(), dan cancel()).
     * Aman dipanggil bersamaan: baris pesanan dikunci dan bersifat idempoten.
     *
     * @return string 'ok' | 'amount_mismatch' | 'ignored'
     */
    public function applyPayload(Pesanan $pesanan, array $payload): string
    {
        $statusChange = null; // <-- baru

        $result = DB::transaction(function () use ($pesanan, $payload, &$statusChange) {
            $locked = Pesanan::with('product')->lockForUpdate()->find($pesanan->id);

            if (! $locked) {
                return 'ignored';
            }

            $newStatus       = $this->resolveStatus($payload, $locked->status);
            $incomingOrderId = (string) ($payload['order_id'] ?? '');
            $isOtherCode     = $incomingOrderId !== ''
                && $locked->order_code
                && $incomingOrderId !== $locked->order_code;

            // ===== Notifikasi dari order_code LAMA (sudah diganti saat token kedaluwarsa) =====
            if ($isOtherCode) {
                // Expire/cancel/pending milik kode lama tidak boleh mengubah status kode yang aktif
                if ($newStatus !== 'paid') {
                    return 'ignored';
                }



                // Sudah lunas lewat kode lain, berarti pembayaran ganda
                if ($locked->status === 'paid') {
                    report(new \Exception(
                        "DOUBLE PAYMENT pesanan #{$locked->id}: sudah lunas lewat {$locked->order_code}, "
                            . "masuk lagi {$incomingOrderId} (transaction_id: " . ($payload['transaction_id'] ?? '-') . "). Perlu refund."
                    ));

                    PaymentIssue::record(
                        'double_payment',
                        "Pesanan #{$locked->id} sudah lunas lewat {$locked->order_code}, masuk lagi {$incomingOrderId}. Perlu refund.",
                        $locked->id,
                        $incomingOrderId,
                        $payload['transaction_id'] ?? null,
                        $payload
                    );

                    return 'ignored'; // jangan timpa transaction_id / payment_type
                }
                // Belum lunas dan kode lama dibayar: terima (lanjut ke verifikasi nominal)
            }

            // ===== Verifikasi nominal =====
            // $expected = $locked->gross_amount ?? (int) round($locked->product->price);
            // $received = (string) ($payload['gross_amount'] ?? '');

            // if (! $this->isAmountValid((int) $expected, $received)) {
            //     report(new \Exception(
            //         "Midtrans amount mismatch untuk order {$incomingOrderId}: expected {$expected}, got {$received}"
            //     ));

            //     return 'amount_mismatch';
            // }
            $charge = $incomingOrderId !== ''
                ? PesananCharge::where('order_code', $incomingOrderId)->where('pesanan_id', $locked->id)->first()
                : null;

            $expected = $charge?->gross_amount
                        ?? $locked->gross_amount
                        ?? max(0, $locked->product->final_price - (int) $locked->discount_amount);

            $received = (string) ($payload['gross_amount'] ?? '');

            if (! $this->isAmountValid((int) $expected, $received)) {
                report(new \Exception(
                    "Midtrans amount mismatch untuk order {$incomingOrderId}: expected {$expected}, got {$received}"
                ));

                PaymentIssue::record(
                    'amount_mismatch',
                    "Order {$incomingOrderId}: diharapkan {$expected}, diterima {$received}.",
                    $locked->id,
                    $incomingOrderId,
                    $payload['transaction_id'] ?? null,
                    $payload
                );

                return 'amount_mismatch';
            }

            // ===== Guard anti-downgrade =====
            $final = ['paid', 'refunded', 'partially_refunded', 'cancel'];

            if (in_array($locked->status, $final)) {
                $valid = $newStatus === $locked->status
                    || ($locked->status === 'paid' && in_array($newStatus, ['refunded', 'partially_refunded']))
                    // Dibatalkan lokal tapi popup masih terbuka lalu dibayar: uang sudah masuk, terima
                    || ($locked->status === 'cancel' && $newStatus === 'paid');

                if (! $valid) {
                    if (! ($locked->status === 'cancel' && $newStatus === 'failed')) {
                        report(new \Exception(
                            "Midtrans diabaikan untuk order {$locked->order_code}: '{$locked->status}' -> '{$newStatus}'"
                                . ' (periksa manual, kemungkinan perlu refund)'
                        ));
                        PaymentIssue::record(
                            'status_ignored',
                            "Order {$locked->order_code}: '{$locked->status}' -> '{$newStatus}' diabaikan (periksa manual, mungkin perlu refund).",
                            $locked->id,
                            $incomingOrderId ?: $locked->order_code,
                            $payload['transaction_id'] ?? null,
                            $payload
                        );
                    }

                    return 'ignored';
                }

                if ($locked->status === 'cancel' && $newStatus === 'paid') {
                    report(new \Exception(
                        "Pesanan #{$locked->id} berstatus cancel tetapi dibayar ({$incomingOrderId}). Diaktifkan kembali sebagai paid."
                    ));
                    PaymentIssue::record(
                        'cancel_paid',
                        "Pesanan #{$locked->id} berstatus cancel tetapi dibayar ({$incomingOrderId}). Diaktifkan kembali sebagai paid.",
                        $locked->id,
                        $incomingOrderId,
                        $payload['transaction_id'] ?? null,
                        $payload
                    );
                }
            }

            // Kode lama yang dibayar menjadi kode resmi pesanan ini
            if ($isOtherCode) {
                $locked->order_code = $incomingOrderId;

                if ($charge) {
                    $locked->gross_amount    = $charge->gross_amount;
                    $locked->discount_amount = $charge->discount_amount;
                    $locked->voucher_id      = $charge->voucher_id;
                    $locked->voucher_code    = $charge->voucher_id
                        ? Voucher::whereKey($charge->voucher_id)->value('code')
                        : null;
                }
            }

            $statusBefore = $locked->status;
            $locked->status         = $newStatus;
            $locked->payment_type   = $payload['payment_type'] ?? $locked->payment_type;
            $locked->transaction_id = $payload['transaction_id'] ?? $locked->transaction_id;

            if ($newStatus === 'paid' && ! $locked->paid_at) {   // <-- GANTI BLOK INI
                $locked->paid_at = now();

                // Voucher yang benar-benar dipakai pada transaksi ini
                $voucherId = $charge ? $charge->voucher_id : $locked->voucher_id;

                if ($voucherId) {
                    Voucher::where('id', $voucherId)->increment('used_count');
                }
            }


            $locked->save();

            if ($statusBefore !== $newStatus && in_array($newStatus, PaymentStatusNotification::NOTIFIABLE, true)) {
                $statusChange = ['status' => $newStatus, 'product' => $locked->product->name ?? 'Undangan'];
            }

            return 'ok';
        });

        $pesanan->refresh();

        if ($result === 'ok' && $statusChange) {
            try {
                $pesanan->user?->notify(new PaymentStatusNotification(
                    $pesanan->id, $statusChange['product'], $statusChange['status']
                ));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $result;
    }

    public function createPaymentLink(array $payload): array
    {
        $response = $this->api->post('/v1/payment-links', ['json' => $payload]);

        return json_decode((string) $response->getBody(), true) ?? [];
    }
}
