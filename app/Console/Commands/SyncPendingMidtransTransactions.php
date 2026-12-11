<?php

namespace App\Console\Commands;

use App\Models\Pesanan;
use App\Services\MidtransService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SyncPendingMidtransTransactions extends Command
{
    protected $signature = 'midtrans:sync-pending';

    protected $description = 'Sinkronkan status pesanan pending/challenge dengan Midtrans (jaga-jaga webhook terlewat)';

    public function handle(MidtransService $midtrans): int
    {
        if (config('services.payment.mode') === 'whatsapp') {
            $this->info('Mode WhatsApp: sinkron Midtrans dilewati.');
            return self::SUCCESS;
        }
        
        $pesanans = Pesanan::with('product')
            ->whereIn('status', ['pending', 'challenge'])
            ->whereNotNull('order_code')
            ->get();

        foreach ($pesanans as $pesanan) {
            // Kunci yang sama dengan pay()/cancel()/store()
            $lock = Cache::lock(Pesanan::payLockKey($pesanan->user_id, $pesanan->product_id), 60);

            if (! $lock->get()) {
                continue;
            }

            try {
                $remote = $midtrans->getStatus($pesanan->order_code);

                if ((string) ($remote['status_code'] ?? '') === '404') {
                    // Tidak pernah di-charge; tandai expired hanya setelah token benar-benar mati (TTL + jeda)
                    $since = $pesanan->snap_token_at ?? $pesanan->updated_at;
                    $batas = now()->subMinutes(Pesanan::TOKEN_TTL_MINUTES + Pesanan::TOKEN_MARGIN_MINUTES);

                    if ($since && $since->lt($batas)) {
                        $pesanan->status = 'expired';
                        $pesanan->save();
                        $this->line("#{$pesanan->id} {$pesanan->order_code}: expired (tidak pernah di-charge)");
                    }

                    continue;
                }

                $before  = $pesanan->status;
                $outcome = $midtrans->applyPayload($pesanan, $remote);

                $this->line("#{$pesanan->id} {$pesanan->order_code}: {$before} -> {$pesanan->status} ({$outcome})");
            } catch (\Throwable $e) {
                report($e);
                $this->error("#{$pesanan->id} {$pesanan->order_code}: {$e->getMessage()}");
            } finally {
                $lock->release();
            }
        }

        return self::SUCCESS;
    }
}
