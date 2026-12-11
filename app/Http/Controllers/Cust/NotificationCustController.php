<?php

namespace App\Http\Controllers\Cust;

use App\Http\Controllers\Controller;

class NotificationCustController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('cust.notifications', [
            'title'         => 'Notifikasi',
            'notifications' => $user->notifications()->paginate(15),
            'notifUnread'   => $user->unreadNotifications()->count(),

        ]);
    }

    /** Tandai dibaca lalu arahkan ke halaman terkait. */
    public function read(string $id)
    {
        $notif = auth()->user()->notifications()->findOrFail($id);
        $notif->markAsRead();

        $url = $notif->data['url'] ?? null;

        // Hanya redirect ke URL internal
        if ($url && str_starts_with($url, url('/'))) {
            return redirect($url);
        }

        return back();
    }

    public function readAll()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }
}