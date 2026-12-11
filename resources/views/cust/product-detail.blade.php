@extends('layouts.cust.app')

@section('title', 'Product')

@section('content')
    @include('partials.screenshot-guard')

   <style>
        .pd-stage {
            position: relative;
            overflow: hidden;
            height: 560px;
            background: #eef0f4;
            border-radius: 10px;
        }
        .pd-stage iframe {
            position: absolute; top: 0; left: 0; border: 0; background: #fff;
            transform-origin: top left;
        }
        .pd-stage[data-device="mobile"] iframe {
            border-radius: 22px;
            box-shadow: 0 0 0 8px #1b2233, 0 12px 32px rgba(19, 27, 46, .25);
        }
        .pd-stage[data-device="desktop"] iframe {
            border-radius: 4px;
            box-shadow: 0 4px 16px rgba(19, 27, 46, .15);
        }
        .pd-loading {
            position: absolute; inset: 0; z-index: 2;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255, 255, 255, .85);
        }
        @media (max-width: 767.98px) { .pd-stage { height: 520px; } }
    </style>

    <!-- ================= PRODUK ================= -->

    <section class="page-section active" id="page-products">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row mb-4">
            <div class="col-md-12">
                <form action="{{ route('ProductCustIndex') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-end-0" placeholder="Cari produk..."
                            value="{{ request('search') }}">
                        @if (request('search'))
                            <a href="{{ route('ProductCustIndex') }}"
                                class="btn btn-outline-success border-start-0 border-end-0">
                                <i class="bi bi-x"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-outline-success border-start-0">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="row g-4">

                           {{-- ===== KIRI: PREVIEW TEMPLATE ===== --}}
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-semibold text-muted">Pratinjau Template</span>
                                    <div class="btn-group btn-group-sm" id="pdDeviceToggle">
                                        <button type="button" class="btn btn-outline-secondary" data-device="desktop">
                                            <i class="bi bi-display"></i> Desktop
                                        </button>
                                        <button type="button" class="btn btn-secondary active" data-device="mobile">
                                            <i class="bi bi-phone"></i> Mobile
                                        </button>
                                    </div>
                                </div>

                                <div class="pd-stage" id="pdStage" data-device="mobile">
                                    <div class="pd-loading" id="pdLoading">
                                        <div class="spinner-border spinner-border-sm text-success me-2"></div>
                                        <span class="small text-muted">Memuat template...</span>
                                    </div>
                                    <iframe id="pdFrame"
                                            src="{{ route('ProductCustDemo', encrypt($product->id)) }}"
                                            sandbox="allow-scripts"
                                            title="Pratinjau {{ $product->name }}"></iframe>
                                </div>

                                <div class="small text-muted mt-2">
                                    <i class="bi bi-info-circle"></i> Ditampilkan dengan data contoh. Data asli diisi setelah Anda menekan "Pesan".
                                </div>
                            </div>

                            {{-- ===== KANAN: INFORMASI PRODUK ===== --}}
                            <div class="col-md-6 d-flex flex-column justify-content-between">
                                <div>
                                    <h4 class="fw-semibold font-display mb-3">{{ $product->name }}</h4>
                                    @if ($product->diskon > 0)
                                        <small class="text-muted text-decoration-line-through d-block">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </small>
                                    @endif
                                    Rp {{ number_format($product->final_price, 0, ',', '.') }}
                                    <p class="text-muted mb-3">{{ $product->description }}</p>
                                </div>

                                <div class="d-grid gap-2 d-md-flex">
                                    @if ($blocking && $blocking->status === 'paid')
                                        <a href="{{ route('dashboardCust', encrypt($blocking->id)) }}"
                                            class="btn btn-success flex-fill">
                                            <i class="bi bi-bar-chart-line"></i> Kelola Undangan
                                        </a>
                                    @elseif ($blocking)
                                        <a href="{{ route('PesananCustPreview', encrypt($blocking->id)) }}"
                                            class="btn btn-warning flex-fill">
                                            <i class="bi bi-hourglass-split"></i> Lanjutkan Pembayaran
                                        </a>
                                    @else
                                        <a href="{{ route('PesananCustCreate', encrypt($product->id)) }}"
                                            class="btn btn-outline-success flex-fill">
                                            <i class="bi bi-cart-check"></i> Pesan
                                        </a>
                                        <form method="POST"
                                            action="{{ route('WishlistCustToggle', encrypt($product->id)) }}"
                                            class="flex-fill">
                                            @csrf
                                            <button type="submit"
                                                class="btn w-100 {{ $isWishlisted ? 'btn-warning' : 'btn-outline-warning' }}">
                                                <i class="bi {{ $isWishlisted ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                Wishlist
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
(function () {
    const stage = document.getElementById('pdStage');
    const frame = document.getElementById('pdFrame');
    const loading = document.getElementById('pdLoading');
    const btns = document.querySelectorAll('#pdDeviceToggle [data-device]');
    let mode = 'mobile';

    function apply() {
        stage.dataset.device = mode;
        const cw = stage.clientWidth, ch = stage.clientHeight;
        if (!cw || !ch) return;

        let vw, vh, scale;
        if (mode === 'mobile') {
            vw = 375; vh = 780;
            scale = Math.min(1, (cw - 32) / vw, (ch - 32) / vh);
        } else {
            vw = 1280;
            scale = Math.min(1, cw / vw);
            vh = ch / scale;
        }

        frame.style.width = vw + 'px';
        frame.style.height = vh + 'px';
        frame.style.transform = `scale(${scale})`;
        frame.style.left = ((cw - vw * scale) / 2) + 'px';
        frame.style.top = ((ch - vh * scale) / 2) + 'px';
    }

    btns.forEach(b => b.addEventListener('click', () => {
        mode = b.dataset.device;
        btns.forEach(x => {
            const on = x === b;
            x.classList.toggle('active', on);
            x.classList.toggle('btn-secondary', on);
            x.classList.toggle('btn-outline-secondary', !on);
        });
        apply();
    }));

    frame.addEventListener('load', () => loading.classList.add('d-none'));
    new ResizeObserver(apply).observe(stage);
    apply();
})();
</script>
@endsection
