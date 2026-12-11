@extends('layouts.admin.admin')

@section('content')
<a href="{{ route('admin.pesanans.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="d-flex justify-content-between flex-wrap gap-2 my-2">
    <h4>Pesanan #{{ $pesanan->id }} <span class="badge bg-secondary fs-6">{{ $pesanan->status }}</span></h4>
    <div class="d-flex gap-2">
        @if ($pesanan->status === 'paid')
            <a target="_blank" href="{{ route('PesananCustPublicRender', $pesanan->public_token) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-eye"></i> Lihat undangan</a>
        @endif

        @if (in_array($pesanan->status, ['pending', 'expired', 'failed']) && $pesanan->order_code)
            <form method="POST" action="{{ route('admin.pesanans.confirm', $pesanan) }}"
                onsubmit="return confirm('Pastikan dana sudah masuk. Tandai pesanan ini LUNAS?')">@csrf
                <button class="btn btn-sm btn-success"><i class="bi bi-check2-circle"></i> Konfirmasi Lunas</button>
            </form>
        @endif

        @if ($pesanan->order_code && config('services.payment.mode') !== 'whatsapp')
            {{-- @if ($pesanan->order_code) --}}
                <form method="POST" action="{{ route('admin.pesanans.sync', $pesanan) }}">@csrf
                    <button class="btn btn-sm btn-primary"><i class="bi bi-arrow-repeat"></i> Sinkron dari Midtrans</button>
                </form>
            {{-- @endif --}}
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card"><div class="card-header bg-white"><b>Detail</b></div>
        <table class="table table-sm mb-0">
            @foreach ([
                'User' => ($pesanan->user->name ?? '-') . ' (' . ($pesanan->user->email ?? '-') . ')',
                'Produk' => $pesanan->product->name ?? '-',
                'Order code' => $pesanan->order_code ?? '-',
                'Harga produk' => 'Rp ' . number_format($pesanan->product->price ?? 0, 0, ',', '.'),
                'Diskon produk' => 'Rp ' . number_format(max(0, ($pesanan->product->price ?? 0) - ($pesanan->gross_amount ?? 0) - $pesanan->discount_amount), 0, ',', '.'),
                'Voucher' => $pesanan->voucher_code ?? '-',
                'Diskon' => 'Rp ' . number_format($pesanan->discount_amount, 0, ',', '.'),
                'Total ditagih' => $pesanan->gross_amount !== null ? 'Rp ' . number_format($pesanan->gross_amount, 0, ',', '.') : '-',
                'Metode' => $pesanan->payment_type ?? '-',
                'Transaction ID' => $pesanan->transaction_id ?? '-',
                'Dibayar' => $pesanan->paid_at?->format('d M Y H:i') ?? '-',
                'Tanggal acara' => $pesanan->eventDate()?->translatedFormat('d F Y H:i') ?? '-',
                'Perubahan tanggal' => (int) $pesanan->date_changes . ' / ' . \App\Models\Pesanan::MAX_DATE_CHANGES,
            ] as $k => $v)
                <tr><th class="w-50 fw-normal text-muted">{{ $k }}</th><td class="small">{{ $v }}</td></tr>
            @endforeach
        </table></div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3"><div class="card-header bg-white"><b>Riwayat tagihan (order code)</b></div>
        <table class="table table-sm mb-0 small">
            <thead><tr><th>Order code</th><th>Total</th><th>Diskon</th><th>Waktu</th></tr></thead>
            @forelse ($pesanan->charges as $c)
                <tr>
                    <td class="font-monospace">{{ $c->order_code }}</td>
                    <td>{{ number_format($c->gross_amount, 0, ',', '.') }}</td>
                    <td>{{ number_format($c->discount_amount, 0, ',', '.') }}</td>
                    <td>{{ $c->created_at->format('d M H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada.</td></tr>
            @endforelse
        </table></div>

        <div class="card"><div class="card-header bg-white"><b>Masalah pembayaran</b></div>
        <div class="list-group list-group-flush">
            @forelse ($issues as $i)
                <div class="list-group-item small">
                    <span class="badge {{ $i->status === 'open' ? 'bg-danger' : 'bg-success' }}">{{ $i->typeLabel() }}</span>
                    {{ $i->message }}
                </div>
            @empty
                <div class="list-group-item text-muted small">Tidak ada.</div>
            @endforelse
        </div></div>
    </div>
</div>
@endsection