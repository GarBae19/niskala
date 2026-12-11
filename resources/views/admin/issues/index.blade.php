@extends('layouts.admin.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h4 class="mb-0">Masalah Pembayaran</h4>
    <form class="d-flex gap-2" method="GET">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            @foreach (['open' => 'Terbuka', 'resolved' => 'Selesai', 'all' => 'Semua'] as $k => $v)
                <option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua tipe</option>
            @foreach (\App\Models\PaymentIssue::TYPES as $k => $v)
                <option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </form>
</div>

@forelse ($issues as $i)
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <span class="badge {{ $i->status === 'open' ? 'bg-danger' : 'bg-success' }}">{{ $i->typeLabel() }}</span>
                    <span class="text-muted small ms-2">{{ $i->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="small font-monospace text-muted">
                    {{ $i->order_code ?? '-' }} @if ($i->transaction_id) · trx {{ $i->transaction_id }} @endif
                </div>
            </div>

            <p class="mt-2 mb-2">{{ $i->message }}</p>

            @if ($i->pesanan)
                <div class="small mb-2">
                    Pesanan <a href="{{ route('admin.pesanans.show', $i->pesanan) }}">#{{ $i->pesanan->id }}</a>
                    · {{ $i->pesanan->user->name ?? '-' }} · status <b>{{ $i->pesanan->status }}</b>
                </div>
            @endif

            @if ($i->payload)
                <details class="mb-2"><summary class="small text-muted">Payload Midtrans</summary>
                    <pre class="small bg-light p-2 rounded mt-1">{{ json_encode($i->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </details>
            @endif

            @if ($i->status === 'open')
                <form method="POST" action="{{ route('admin.issues.resolve', $i) }}" class="input-group input-group-sm">
                    @csrf @method('PATCH')
                    <input name="resolution_note" class="form-control" required placeholder="Catatan tindak lanjut (mis. refund via dashboard Midtrans, ref ...)">
                    <button class="btn btn-success">Tandai selesai</button>
                </form>
                <div class="form-text">Refund dilakukan di dashboard Midtrans; di sini hanya mencatat tindak lanjutnya.</div>
            @else
                <div class="small text-muted">
                    Selesai {{ $i->resolved_at?->format('d M Y H:i') }} oleh {{ $i->resolver->name ?? '-' }}:
                    <i>{{ $i->resolution_note }}</i>
                    <form method="POST" action="{{ route('admin.issues.reopen', $i) }}" class="d-inline">
                        @csrf @method('PATCH') <button class="btn btn-link btn-sm p-0 ms-2">Buka kembali</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="card"><div class="card-body text-center text-muted py-5">Tidak ada data.</div></div>
@endforelse

{{ $issues->links() }}
@endsection