@extends('layouts.admin.admin')

@section('content')
@php
    $isEdit = $voucher->exists;
    $dt = fn ($f) => old($f, $voucher->$f?->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i'));
@endphp
<h4 class="mb-3">{{ $isEdit ? 'Edit' : 'Tambah' }} Voucher</h4>

<form method="POST" class="card card-body" style="max-width:640px"
      action="{{ $isEdit ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store') }}">
    @csrf @if ($isEdit) @method('PUT') @endif

    <div class="mb-3"><label class="form-label">Kode</label>
        <input name="code" class="form-control text-uppercase" required value="{{ old('code', $voucher->code) }}"></div>

    <div class="row mb-3">
        <div class="col"><label class="form-label">Tipe</label>
            <select name="type" class="form-select">
                <option value="percent" @selected(old('type', $voucher->type) === 'percent')>Persen (%)</option>
                <option value="fixed" @selected(old('type', $voucher->type) === 'fixed')>Nominal (Rp)</option>
            </select></div>
        <div class="col"><label class="form-label">Nilai</label>
            <input type="number" name="value" min="1" class="form-control" required value="{{ old('value', $voucher->value) }}"></div>
        <div class="col"><label class="form-label">Maks. diskon (khusus %)</label>
            <input type="number" name="max_discount" min="1" class="form-control" value="{{ old('max_discount', $voucher->max_discount) }}"></div>
    </div>

    <div class="row mb-3">
        <div class="col"><label class="form-label">Min. pembelian (Rp)</label>
            <input type="number" name="min_purchase" min="0" class="form-control" value="{{ old('min_purchase', $voucher->min_purchase ?? 0) }}"></div>
        <div class="col"><label class="form-label">Kuota (kosong = tanpa batas)</label>
            <input type="number" name="quota" min="1" class="form-control" value="{{ old('quota', $voucher->quota) }}"></div>
    </div>

    <div class="row mb-3">
        <div class="col"><label class="form-label">Mulai (WIB)</label>
            <input type="datetime-local" name="starts_at" class="form-control" value="{{ $dt('starts_at') }}"></div>
        <div class="col"><label class="form-label">Berakhir (WIB)</label>
            <input type="datetime-local" name="expires_at" class="form-control" value="{{ $dt('expires_at') }}"></div>
    </div>

    <div class="form-check form-switch mb-3">
        <input type="checkbox" class="form-check-input" name="is_active" value="1" id="act" @checked(old('is_active', $voucher->is_active))>
        <label for="act" class="form-check-label">Aktif</label>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection