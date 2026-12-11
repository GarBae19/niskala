@extends('layouts.admin.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
    <h4 class="mb-0">User</h4>
    <form method="GET" class="d-flex gap-2">
        <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama / email">
        <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua role</option>
            <option value="admin" @selected(request('role') === 'admin')>admin</option>
            <option value="customer" @selected(request('role') === 'customer')>customer</option>
        </select>
    </form>
</div>

<div class="card"><div class="table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Pesanan</th><th>Daftar</th><th></th></tr></thead>
    @foreach ($users as $u)
        <tr>
            <td>{{ $u->name }}</td><td>{{ $u->email }}</td>
            <td><span class="badge {{ $u->role === 'admin' ? 'bg-dark' : 'bg-secondary' }}">{{ $u->role }}</span></td>
            <td>{{ $u->pesanans_count }}</td>
            <td class="small">{{ $u->created_at->format('d M Y') }}</td>
            <td class="text-end">
                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                @if ($u->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</table></div></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection