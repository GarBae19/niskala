@extends('layouts.cust.app')

@section('title', 'Notifikasi')

@section('content')
<section class="page-section active">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <div class="font-display fs-4 fw-semibold">Notifikasi</div>
            <div class="text-muted-soft small">Pembayaran, ucapan tamu, dan pengingat acara.</div>
        </div>
        @if ($notifUnread > 0)
            <form method="POST" action="{{ route('NotifCustReadAll') }}">
                @csrf
                <button class="btn btn-sm btn-outline-success">
                    <i class="bi bi-check2-all"></i> Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="card">
        <div class="list-group list-group-flush">
            @forelse ($notifications as $n)
                <form method="POST" action="{{ route('NotifCustRead', $n->id) }}">
                    @csrf
                    <button type="submit"
                        class="list-group-item list-group-item-action d-flex gap-3 align-items-start text-start {{ $n->read_at ? '' : 'bg-light' }}">
                        <i class="bi {{ $n->data['icon'] ?? 'bi-bell' }} text-{{ $n->data['color'] ?? 'secondary' }} fs-5"></i>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-semibold">
                                    {{ $n->data['title'] ?? 'Notifikasi' }}
                                    @unless ($n->read_at)
                                        <span class="badge bg-danger ms-1">Baru</span>
                                    @endunless
                                </span>
                                <span class="small font-mono text-muted-soft">{{ $n->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="small text-muted-soft">{{ $n->data['message'] ?? '' }}</div>
                        </div>
                    </button>
                </form>
            @empty
                <div class="text-center text-muted-soft py-5">
                    <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
</section>
@endsection