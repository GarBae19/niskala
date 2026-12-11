<?php

namespace App\Console\Commands;

use App\Models\Pesanan;
use App\Notifications\EventReminderNotification;
use Illuminate\Console\Command;

class SendEventReminders extends Command
{
    protected $signature = 'invitations:remind';

    protected $description = 'Kirim pengingat H-7 dan H-1 acara ke pemilik undangan';

    public function handle(): int
    {
        $today = now(Pesanan::EVENT_TZ)->startOfDay();

        Pesanan::with(['product', 'user'])
            ->where('status', 'paid')
            ->get()
            ->each(function (Pesanan $p) use ($today) {
                $event = $p->eventDate();

                if (! $event || ! $p->user) {
                    return;
                }

                $days = (int) $today->diffInDays(
                    $event->copy()->setTimezone(Pesanan::EVENT_TZ)->startOfDay(),
                    false
                );

                if (! in_array($days, [7, 1], true)) {
                    return;
                }

                // Hindari duplikat bila command berjalan lebih dari sekali
                $sudah = $p->user->notifications()
                    ->where('type', EventReminderNotification::class)
                    ->where('data->pesanan_id', $p->id)
                    ->where('data->days', $days)
                    ->exists();

                if ($sudah) {
                    return;
                }

                $p->user->notify(new EventReminderNotification($p->id, $p->product->name, $days));
                $this->line("#{$p->id}: pengingat H-{$days} terkirim");
            });

        return self::SUCCESS;
    }
}