<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class NewWishNotification extends Notification
{
    public function __construct(
        public int $pesananId,
        public string $nama,
        public string $kehadiran,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $label = match ($this->kehadiran) {
            'hadir'       => 'akan hadir',
            'tidak_hadir' => 'tidak bisa hadir',
            default       => 'masih ragu-ragu',
        };

        return [
            'type'       => 'wish',
            'icon'       => 'bi-chat-heart-fill',
            'color'      => 'primary',
            'title'      => 'Ucapan baru',
            'message'    => "{$this->nama} mengirim ucapan dan {$label}.",
            'url'        => route('dashboardCust', encrypt($this->pesananId)),
            'pesanan_id' => $this->pesananId,
        ];
    }
}