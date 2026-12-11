<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class PaymentStatusNotification extends Notification
{
    /** Status yang memicu notifikasi ke customer. */
    public const NOTIFIABLE = ['paid', 'failed', 'expired', 'refunded', 'partially_refunded'];

    public function __construct(
        public int $pesananId,
        public string $productName,
        public string $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $enc = encrypt($this->pesananId);

        [$icon, $color, $title, $message, $url] = match ($this->status) {
            'paid' => [
                'bi-check-circle-fill', 'success',
                'Pembayaran berhasil',
                "Pembayaran undangan {$this->productName} sudah kami terima. Undangan Anda aktif!",
                route('dashboardCust', $enc),
            ],
            'failed' => [
                'bi-x-circle-fill', 'danger',
                'Pembayaran gagal',
                "Pembayaran untuk {$this->productName} gagal diproses. Silakan coba lagi.",
                route('PesananCustPreview', $enc),
            ],
            'expired' => [
                'bi-clock-history', 'warning',
                'Pembayaran kedaluwarsa',
                "Batas waktu pembayaran {$this->productName} telah habis. Anda bisa membayar ulang.",
                route('PesananCustPreview', $enc),
            ],
            default => [
                'bi-arrow-counterclockwise', 'secondary',
                'Pembayaran dikembalikan',
                "Pembayaran {$this->productName} telah di-refund.",
                route('PesananCustIndex'),
            ],
        };

        return [
            'type'       => 'payment',
            'icon'       => $icon,
            'color'      => $color,
            'title'      => $title,
            'message'    => $message,
            'url'        => $url,
            'pesanan_id' => $this->pesananId,
        ];
    }
}