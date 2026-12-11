<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class EventReminderNotification extends Notification
{
    public function __construct(
        public int $pesananId,
        public string $productName,
        public int $days,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'       => 'reminder',
            'icon'       => 'bi-calendar-heart-fill',
            'color'      => 'warning',
            'title'      => $this->days === 1 ? 'Acara besok!' : "Acara {$this->days} hari lagi",
            'message'    => "Undangan {$this->productName}: pastikan data tamu dan detail acara sudah lengkap.",
            'url'        => route('dashboardCust', encrypt($this->pesananId)),
            'pesanan_id' => $this->pesananId,
            'days'       => $this->days,
        ];
    }
}