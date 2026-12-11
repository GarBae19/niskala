@extends('layouts.admin.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Voucher</h4>
    <a href="{{ route('admin.vouchers.create') }}" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>

<div class="card"><div class="table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>Kode</th><th>Diskon</th><th>Min. beli</th><th>Terpakai</th><th>Berlaku</th><th>Status</th><th></th></tr></thead>
    @forelse ($vouchers as $v)
        <tr>
            <td class="font-monospace fw-semibold">{{ $v->code }}</td>
            <td>{{ $v->type === 'percent' ? $v->value . '%' . ($v->max_discount ? ' (maks Rp ' . number_format($v->max_discount, 0, ',', '.') . ')' : '') : 'Rp ' . number_format($v->value, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($v->min_purchase, 0, ',', '.') }}</td>
            <td>{{ $v->used_count }} / {{ $v->quota ?? '∞' }}</td>
            <td class="small">{{ $v->starts_at?->setTimezone('Asia/Jakarta')->format('d M Y H:i') ?? '—' }}<br>s/d {{ $v->expires_at?->setTimezone('Asia/Jakarta')->format('d M Y H:i') ?? '—' }}</td>
            <td><span class="badge {{ $v->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $v->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="text-end">
                <a href="{{ route('admin.vouchers.edit', $v) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.vouchers.destroy', $v) }}" class="d-inline" onsubmit="return confirm('Hapus voucher?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada voucher.</td></tr>
    @endforelse
</table></div></div>
<div class="mt-3">{{ $vouchers->links() }}</div>
@endsection