@extends('layouts.admin.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
    <h4 class="mb-0">Pesanan</h4>
    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Order code / user">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach ($statuses as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>@endforeach
        </select>
        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="card"><div class="table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>#</th><th>Order code</th><th>User</th><th>Produk</th><th>Total</th><th>Status</th><th>Dibuat</th></tr></thead>
    <tbody>
    @forelse ($pesanans as $p)
        <tr>
            <td><a href="{{ route('admin.pesanans.show', $p) }}">#{{ $p->id }}</a></td>
            <td class="font-monospace small">{{ $p->order_code ?? '-' }}</td>
            <td>{{ $p->user->name ?? '-' }}<div class="small text-muted">{{ $p->user->email ?? '' }}</div></td>
            <td>{{ $p->product->name ?? '-' }}</td>
            <td>{{ $p->gross_amount !== null ? 'Rp ' . number_format($p->gross_amount, 0, ',', '.') : '-' }}</td>
            <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
            <td class="small">{{ $p->created_at->format('d M Y') }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $pesanans->links() }}</div>
@endsection