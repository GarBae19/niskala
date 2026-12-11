@extends('layouts.admin.admin')

@section('content')
<h4 class="mb-3">Edit User</h4>
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="card card-body" style="max-width:520px">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama</label>
        <input name="name" class="form-control" required value="{{ old('name', $user->name) }}"></div>
    <div class="mb-3"><label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="{{ old('email', $user->email) }}"></div>
    <div class="mb-3"><label class="form-label">Role</label>
        <select name="role" class="form-select">
            @foreach (['customer', 'admin'] as $r)<option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ $r }}</option>@endforeach
        </select></div>
    <div class="mb-3"><label class="form-label">Password baru (opsional)</label>
        <input type="password" name="password" class="form-control" autocomplete="new-password"></div>
    <div class="mb-3"><label class="form-label">Konfirmasi password</label>
        <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
    <div class="d-flex gap-2">
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection