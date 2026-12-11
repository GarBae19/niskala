<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentIssue;
use App\Models\Pesanan;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';

        $stats = [
            'revenue'   => (int) Pesanan::where('status', 'paid')->sum('gross_amount'),
            'paid'      => Pesanan::where('status', 'paid')->count(),
            'pending'   => Pesanan::whereIn('status', ['pending', 'challenge'])->count(),
            'customers' => User::where('role', 'customer')->count(),
            'products'  => Product::count(),
            'vouchers'  => Voucher::where('is_active', true)->count(),
            'issues'    => PaymentIssue::where('status', 'open')->count(),
        ];

        $openIssues   = PaymentIssue::with('pesanan')->where('status', 'open')->latest()->limit(5)->get();
        $recentOrders = Pesanan::with(['product', 'user'])->latest()->limit(8)->get();

        return view('admin.dashboard', compact('title', 'stats', 'openIssues', 'recentOrders'));
    }
}