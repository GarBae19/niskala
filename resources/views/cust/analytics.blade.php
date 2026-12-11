@extends('layouts.cust.dashboard')

@section('title', 'Analitik Undangan')

@push('styles')
<style>
    .stat-card {
        border: 1px solid #e4e7ef;
        border-radius: 12px;
        background: #fff;
        padding: 18px 20px;
        height: 100%;
    }

    .stat-card .label {
        font-size: .78rem;
        color: var(--muted);
        margin-bottom: 6px;
    }

    .stat-card .value {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 1.55rem;
        font-weight: 500;
        line-height: 1;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .stat-icon.bg-teal { background: var(--teal-dim); color: var(--teal); }
    .stat-icon.bg-amber { background: var(--amber-dim); color: var(--amber); }
    .stat-icon.bg-coral { background: var(--coral-dim); color: var(--coral); }
    .stat-icon.bg-ink { background: #e7ece9; color: var(--ink); }

    .rsvp-bar {
        display: flex;
        height: 14px;
        border-radius: 999px;
        overflow: hidden;
        background: #eef0f4;
    }

    .rsvp-bar span {
        height: 100%;
        transition: width .3s ease;
    }

    .rsvp-legend {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        margin-top: 14px;
        font-size: .82rem;
    }

    .rsvp-legend .dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }

    .wish-item {
        border-bottom: 1px solid #eef0f4;
        padding: 12px 0;
    }

    .wish-item:last-child {
        border-bottom: none;
    }

    .wish-item .nama {
        font-weight: 600;
        font-size: .9rem;
    }

    .wish-item .pesan {
        color: var(--text);
        font-size: .86rem;
        margin-top: 3px;
    }

    .wish-item .meta {
        font-size: .72rem;
        color: var(--muted);
        font-family: 'IBM Plex Mono', monospace;
    }

    .countdown-pill {
        background: var(--teal-dim);
        color: var(--teal);
        border-radius: 999px;
        padding: 6px 14px;
        font-size: .8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>
@endpush

@section('content')

    {{-- ===== HEADER ===== --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <a href="{{ route('PesananCustIndex') }}" class="small text-decoration-none text-muted-soft d-inline-flex align-items-center gap-1 mb-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
            </a>
            <div class="font-display fs-3 fw-semibold mb-1">{{ $invitationTitle }}</div>
            <div class="text-muted-soft small d-flex flex-wrap align-items-center gap-2">
                <span>{{ $pesanan->product->name }}</span>
                @if($eventDate)
                    <span>&middot;</span>
                    <span>{{ $eventDate->translatedFormat('d F Y') }}</span>
                @endif
                
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if(!is_null($daysUntilEvent))
                <span class="countdown-pill">
                    <i class="bi bi-calendar-heart"></i>
                    @if($daysUntilEvent > 0)
                        H-{{ $daysUntilEvent }} menuju acara
                    @elseif($daysUntilEvent === 0)
                        Hari ini acaranya!
                    @else
                        Acara sudah berlalu
                    @endif
                </span>
            @endif

            <a href="{{ route('PesananCustPublicRender', $pesanan->public_token) }}" target="_blank"                class="btn btn-success btn-sm">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Undangan
            </a>
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon bg-ink"><i class="bi bi-chat-heart"></i></div>
                <div>
                    <div class="label">Total Ucapan</div>
                    <div class="value">{{ $stats['total_wishes'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon bg-teal"><i class="bi bi-person-check"></i></div>
                <div>
                    <div class="label">Akan Hadir</div>
                    <div class="value">{{ $stats['hadir'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon bg-coral"><i class="bi bi-person-x"></i></div>
                <div>
                    <div class="label">Tidak Hadir</div>
                    <div class="value">{{ $stats['tidak_hadir'] }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card d-flex align-items-start gap-3">
                <div class="stat-icon bg-amber"><i class="bi bi-question-circle"></i></div>
                <div>
                    <div class="label">Ragu-ragu</div>
                    <div class="value">{{ $stats['ragu'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- ===== RSVP BREAKDOWN ===== --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <span class="fw-semibold font-display">Ringkasan Kehadiran</span>
                </div>
                <div class="card-body">
                    @if($stats['total_wishes'] === 0)
                        <div class="text-center text-muted-soft py-4">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada tamu yang mengisi ucapan &amp; konfirmasi kehadiran.
                        </div>
                    @else
                        @php
                            $pctHadir = $stats['total_wishes'] ? round($stats['hadir'] / $stats['total_wishes'] * 100) : 0;
                            $pctTidak = $stats['total_wishes'] ? round($stats['tidak_hadir'] / $stats['total_wishes'] * 100) : 0;
                            $pctRagu  = max(0, 100 - $pctHadir - $pctTidak);
                        @endphp

                        <div class="rsvp-bar mb-1">
                            <span style="width: {{ $pctHadir }}%; background: var(--teal);"></span>
                            <span style="width: {{ $pctTidak }}%; background: var(--coral);"></span>
                            <span style="width: {{ $pctRagu }}%; background: var(--amber);"></span>
                        </div>

                        <div class="rsvp-legend">
                            <span><span class="dot" style="background:var(--teal);"></span>Hadir ({{ $pctHadir }}%)</span>
                            <span><span class="dot" style="background:var(--coral);"></span>Tidak Hadir ({{ $pctTidak }}%)</span>
                            <span><span class="dot" style="background:var(--amber);"></span>Ragu ({{ $pctRagu }}%)</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted-soft small">Tingkat Konfirmasi Hadir</span>
                            <span class="fw-semibold font-mono fs-5">{{ $stats['attendance_rate'] }}%</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ===== RECENT WISHES ===== --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold font-display">Ucapan &amp; Doa Terbaru</span>
                    <span class="badge bg-light text-dark border">{{ $stats['total_wishes'] }} total</span>
                </div>
                <div class="card-body" style="max-height: 420px; overflow-y: auto;">
                    @forelse($recentWishes as $wish)
                        <div class="wish-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <span class="nama">{{ $wish->nama }}</span>
                                <span class="badge {{ match($wish->kehadiran) {
                                    'hadir' => 'badge-paid',
                                    'tidak_hadir' => 'badge-failed',
                                    default => 'badge-pending',
                                } }}">
                                    {{ match($wish->kehadiran) {
                                        'hadir' => 'Hadir',
                                        'tidak_hadir' => 'Tidak Hadir',
                                        default => 'Ragu-ragu',
                                    } }}
                                </span>
                            </div>
                            @if($wish->pesan)
                                <div class="pesan">{{ $wish->pesan }}</div>
                            @endif
                            <div class="meta mt-1">{{ $wish->created_at->diffForHumans() }}</div>
                        </div>
                    @empty
                        <div class="text-center text-muted-soft py-4">
                            Belum ada ucapan yang masuk.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.getElementById('copyLinkBtn')?.addEventListener('click', function () {
        const link = this.dataset.link;
        navigator.clipboard.writeText(link).then(() => {
            const original = this.innerHTML;
            this.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
            setTimeout(() => { this.innerHTML = original; }, 1800);
        });
    });
</script>
@endpush
