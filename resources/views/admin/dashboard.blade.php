@extends('layouts.admin.admin')

@section('content')
<h4 class="mb-4">Halo, {{ Auth::user()->name }}</h4>

<div class="row g-3 mb-4">
    @foreach ([
        ['Pendapatan (lunas)', 'Rp ' . number_format($stats['revenue'], 0, ',', '.'), 'bi-cash-coin', 'success'],
        ['Pesanan lunas', $stats['paid'], 'bi-check-circle', 'success'],
        ['Menunggu bayar', $stats['pending'], 'bi-hourglass-split', 'warning'],
        ['Masalah terbuka', $stats['issues'], 'bi-exclamation-triangle', $stats['issues'] ? 'danger' : 'secondary'],
        ['Customer', $stats['customers'], 'bi-people', 'primary'],
        ['Produk', $stats['products'], 'bi-box-seam', 'primary'],
        ['Voucher aktif', $stats['vouchers'], 'bi-ticket-perforated', 'primary'],
    ] as [$label, $value, $icon, $color])
        <div class="col-6 col-lg-3">
            <div class="card p-3 h-100">
                <div class="text-muted small"><i class="bi {{ $icon }} text-{{ $color }}"></i> {{ $label }}</div>
                <div class="fs-4 fw-semibold">{{ $value }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <b>Masalah pembayaran terbuka</b>
                <a href="{{ route('admin.issues.index') }}" class="small">Semua</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($openIssues as $i)
                    <a href="{{ route('admin.issues.index') }}" class="list-group-item list-group-item-action">
                        <span class="badge bg-danger">{{ $i->typeLabel() }}</span>
                        <div class="small mt-1">{{ \Illuminate\Support\Str::limit($i->message, 110) }}</div>
                        <div class="small text-muted">{{ $i->created_at->diffForHumans() }}</div>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted">Tidak ada masalah 🎉</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between">
                <b>Pesanan terbaru</b>
                <a href="{{ route('admin.pesanans.index') }}" class="small">Semua</a>
            </div>
            <table class="table mb-0 small align-middle">
                @foreach ($recentOrders as $o)
                    <tr>
                        <td><a href="{{ route('admin.pesanans.show', $o) }}">#{{ $o->id }}</a></td>
                        <td>{{ $o->user->name ?? '-' }}<br><span class="text-muted">{{ $o->product->name ?? '-' }}</span></td>
                        <td class="text-end"><span class="badge bg-secondary">{{ $o->status }}</span></td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection