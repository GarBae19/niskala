<?php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Support\Carbon;

class DashboardCustController extends Controller
{
    /**
     * Dashboard analitik untuk satu undangan yang sudah dibayar.
     *
     * $id adalah ID pesanan yang dienkripsi (encrypt($pesanan->id)),
     * bukan ID user, agar analitik selalu spesifik ke satu undangan.
     */
    public function dashboardCust($id)
    {
        $pesananId = $this->decryptId($id);

        $pesanan = Pesanan::with(['product', 'wishes'])
            ->where('user_id', auth()->id())
            ->findOrFail($pesananId);

        abort_unless(
            $pesanan->status === 'paid',
            403,
            'Analitik hanya tersedia untuk undangan yang sudah dibayar.'
        );

        $wishes = $pesanan->wishes;

        $totalWishes = $wishes->count();
        $hadir       = $wishes->where('kehadiran', 'hadir')->count();
        $tidakHadir  = $wishes->where('kehadiran', 'tidak_hadir')->count();
        $ragu        = $wishes->where('kehadiran', 'ragu')->count();

        $attendanceRate = $totalWishes > 0
            ? (int) round(($hadir / $totalWishes) * 100)
            : 0;

        $stats = [
            'total_wishes'    => $totalWishes,
            'hadir'           => $hadir,
            'tidak_hadir'     => $tidakHadir,
            'ragu'            => $ragu,
            'attendance_rate' => $attendanceRate,
        ];

        $data = $pesanan->data ?? [];

        // Judul undangan: coba dari nama mempelai, fallback ke nama produk/template.
        $invitationTitle = trim(($data['nama_pria'] ?? '').' & '.($data['nama_wanita'] ?? ''), ' & ');
        if ($invitationTitle === '') {
            $invitationTitle = $pesanan->product->name;
        }

        // Tanggal acara: prioritaskan akad, fallback ke resepsi.
        // $eventDate = null;
        // $rawDate = $data['tanggal_akad_iso'] ?? $data['tanggal_resepsi_iso'] ?? null;

        // if ($rawDate) {
        //     try {
        //         $eventDate = Carbon::parse($rawDate);
        //     } catch (\Exception $e) {
        //         $eventDate = null;
        //     }
        // }

        $eventDate = $pesanan->eventDate();

        $daysUntilEvent = $eventDate
            ? (int) now(Pesanan::EVENT_TZ)->startOfDay()
                ->diffInDays($eventDate->copy()->setTimezone(Pesanan::EVENT_TZ)->startOfDay(), false)
            : null;

        // $daysUntilEvent = $eventDate ? now()->startOfDay()->diffInDays($eventDate->copy()->startOfDay(), false) : null;

        $recentWishes = $wishes->sortByDesc('created_at')->take(10)->values();

        $title = 'Analitik Undangan';

        return view('cust.analytics', compact(
            'title',
            'pesanan',
            'stats',
            'invitationTitle',
            'eventDate',
            'daysUntilEvent',
            'recentWishes'
        ));
    }
}