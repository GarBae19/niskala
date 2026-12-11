<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PesananAdminController extends Controller
{
    public function index(Request $request)
    {
        $pesanans = Pesanan::with(['product', 'user'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('order_code', 'like', "%{$s}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
                });
            })
            ->latest()->paginate(20)->withQueryString();

        $statuses = Pesanan::select('status')->distinct()->pluck('status');

        return view('admin.pesanans.index', ['title' => 'Pesanan', 'pesanans' => $pesanans, 'statuses' => $statuses]);
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['product', 'user', 'charges']);

        $issues = \App\Models\PaymentIssue::where('pesanan_id', $pesanan->id)->latest()->get();

        return view('admin.pesanans.show', ['title' => 'Pesanan', 'pesanan' => $pesanan, 'issues' => $issues]);
    }

    /** Tarik status terbaru dari Midtrans lalu terapkan lewat jalur yang sama dengan webhook. */
    public function sync(Pesanan $pesanan, MidtransService $midtrans)
    {
        if (! $pesanan->order_code) {
            return back()->with('error', 'Pesanan belum punya order_code (belum pernah dibayar).');
        }

        $lock = Cache::lock(Pesanan::payLockKey($pesanan->user_id, $pesanan->product_id), 60);

        if (! $lock->get()) {
            return back()->with('error', 'Pesanan sedang diproses, coba lagi sebentar.');
        }

        try {
            $remote = $midtrans->getStatus($pesanan->order_code);

            if ((string) ($remote['status_code'] ?? '') === '404') {
                return back()->with('error', 'Midtrans: transaksi belum pernah di-charge.');
            }

            $before  = $pesanan->status;
            $outcome = $midtrans->applyPayload($pesanan, $remote);

            return back()->with('success', "Sinkron selesai: {$before} → {$pesanan->status} ({$outcome}).");
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Gagal menghubungi Midtrans: ' . $e->getMessage());
        } finally {
            $lock->release();
        }
    }

    public function confirm(Pesanan $pesanan, MidtransService $midtrans)
    {
        if (! in_array($pesanan->status, ['pending', 'expired', 'failed'], true)
            || ! $pesanan->order_code || ! $pesanan->gross_amount) {
            return back()->with('error', 'Pesanan ini tidak bisa dikonfirmasi manual.');
        }

        $lock = Cache::lock(Pesanan::payLockKey($pesanan->user_id, $pesanan->product_id), 60);

        if (! $lock->get()) {
            return back()->with('error', 'Pesanan sedang diproses, coba lagi sebentar.');
        }

        try {
            $outcome = $midtrans->applyPayload($pesanan, [
                'order_id'           => $pesanan->order_code,
                'transaction_status' => 'settlement',
                'gross_amount'       => (string) $pesanan->gross_amount,
                'payment_type'       => 'manual_transfer',
                'transaction_id'     => 'MANUAL-' . $pesanan->order_code,
            ]);

            return back()->with(
                $outcome === 'ok' ? 'success' : 'error',
                $outcome === 'ok' ? 'Pembayaran dikonfirmasi, undangan aktif.' : "Gagal mengonfirmasi ({$outcome})."
            );
        } finally {
            $lock->release();
        }
    }
}