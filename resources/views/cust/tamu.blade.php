@extends('layouts.cust.dashboard')

@section('title', 'Tamu Undangan')

@section('content')
<style>
    .badge-opened {
        display: inline-block;
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-not-opened {
        display: inline-block;
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
</style>
<section class="page-section active">

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('PesananCustIndex') }}" class="small text-decoration-none text-muted-soft d-inline-flex align-items-center gap-1 mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
        <div class="font-display fs-4 fw-semibold">Tamu Undangan — {{ $pesanan->product->name }}</div>
        <div class="text-muted-soft small">Tambahkan nama tamu untuk membuat tautan undangan personal.</div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white">
                    <span class="fw-semibold font-display">Tambah Tamu</span>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('TamuCustStore', encrypt($pesanan->id)) }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-muted">Nama Tamu</label>
                            <textarea name="nama" rows="4" class="form-control"
                                placeholder="Satu nama per baris, cth:&#10;Budi Santoso&#10;Keluarga Bapak Hartono"
                                required>{{ old('nama') }}</textarea>
                            <div class="form-text">Bisa isi lebih dari satu nama, masing-masing di baris baru.</div>
                        </div>
                        @error('nama')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-person-plus"></i> Tambah Tamu
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold font-display">Daftar Tamu</span>
                    <span class="badge bg-light text-dark border">{{ $tamus->count() }} tamu</span>
                </div>
                <div class="card-body p-0" style="max-height:65vh; overflow-y:auto;">
                    @if($tamus->isEmpty())
                    <div class="text-center text-muted-soft py-5">Belum ada tamu ditambahkan.</div>
                    @else
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Status</th>
                                    <th style="width:280px;">Tautan Undangan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tamus as $tamu)
                                @php
$link = route('PesananCustPublicRender', [$pesanan->public_token, $tamu->slug]);

$waText = rawurlencode(
                                "Assalamu'alaikum, {$tamu->nama}\n\nDengan hormat kami mengundang Bapak/Ibu/Saudara/i untuk hadir di acara kami. Info lengkap & RSVP:\n{$link}"
                                );
                                @endphp
                                <tr>
                                    <td>{{ $tamu->nama }}</td>
                                    <td>
                                        @if($tamu->opened_at)
                                            <span class="badge badge-opened">
                                                <i class="fas fa-check-circle"></i> Sudah dibuka
                                            </span>
                                        @else
                                            <span class="badge badge-not-opened">
                                                <i class="fas fa-eye-slash"></i> Belum dibuka
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="text" class="form-control font-mono" value="{{ $link }}" readonly id="link-{{ $tamu->id }}">
                                            <button class="btn btn-outline-secondary" type="button" onclick="copyLink('link-{{ $tamu->id }}', this)">
                                                <i class="bi bi-clipboard"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <a href="https://wa.me/?text={{ $waText }}" target="_blank"
                                            class="btn btn-sm btn-outline-success me-1" title="Bagikan via WhatsApp">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                        <form action="{{ route('TamuCustDestroy', [encrypt($pesanan->id), $tamu->id]) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus tamu {{ $tamu->nama }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function copyLink(inputId, btn) {
        const input = document.getElementById(inputId);
        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(input.value).then(() => {
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2"></i>';
            setTimeout(() => {
                btn.innerHTML = original;
            }, 1500);
        });
    }
</script>
@endsection