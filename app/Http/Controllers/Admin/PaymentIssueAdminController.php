<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentIssue;
use Illuminate\Http\Request;

class PaymentIssueAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'open');

        $issues = PaymentIssue::with(['pesanan.user', 'resolver'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.issues.index', [
            'title'  => 'Masalah Pembayaran',
            'issues' => $issues,
            'status' => $status,
        ]);
    }

    public function resolve(Request $request, PaymentIssue $issue)
    {
        $data = $request->validate(['resolution_note' => 'required|string|max:2000']);

        $issue->update([
            'status'          => 'resolved',
            'resolved_by'     => auth()->id(),
            'resolved_at'     => now(),
            'resolution_note' => $data['resolution_note'],
        ]);

        return back()->with('success', 'Masalah ditandai selesai.');
    }

    public function reopen(PaymentIssue $issue)
    {
        $issue->update(['status' => 'open', 'resolved_by' => null, 'resolved_at' => null]);

        return back()->with('success', 'Masalah dibuka kembali.');
    }
}