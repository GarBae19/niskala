@extends('layouts.cust.app')

@section('title', 'Product')

@section('content')
    @include('partials.screenshot-guard')

    <!-- ================= PRODUK ================= -->

    <style>
        /* Ribbon label pojok kanan atas card */
        .card-ribbon-wrap {
            position: relative;
            overflow: hidden;
        }

        .card-ribbon {
            position: absolute;
            top: 14px;
            right: -32px;
            width: 130px;
            transform: rotate(45deg);
            background: #d9534f;
            /* merah */
            color: #fff;
            text-align: center;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            padding: 4px 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);
            z-index: 5;
            pointer-events: none;
        }

        .category-pills {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 6px;
            -webkit-overflow-scrolling: touch;
        }

        .category-pills::-webkit-scrollbar {
            height: 4px;
        }

        .category-pills::-webkit-scrollbar-thumb {
            background: #c9ced6;
            border-radius: 10px;
        }

        .category-pill {
            flex: 0 0 auto;
            padding: 6px 16px;
            border-radius: 999px;
            border: 1px solid #198754;
            color: #198754;
            background: #fff;
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .category-pill:hover {
            background: #e8f5ee;
            color: #198754;
        }

        .category-pill.active {
            background: #198754;
            color: #fff;
        }
    </style>

    <section class="page-section active" id="page-products">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($unpaidPesanans->isNotEmpty())
            <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div class="flex-grow-1">
                        <div class="fw-semibold mb-1">
                            Kamu punya {{ $unpaidPesanans->count() }} pesanan yang belum dibayar
                        </div>

                        <div class="d-flex flex-column gap-2">
                            @foreach ($unpaidPesanans->take(3) as $item)
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="small">
                                        <span class="fw-semibold">{{ $item->product->name }}</span>
                                        <span
                                            class="badge {{ $item->status === 'draft' ? 'bg-secondary' : 'badge-pending' }} ms-1">
                                            {{ match ($item->status) {
                                                'draft' => 'Draft',
                                                'challenge' => 'Diverifikasi',
                                                default => 'Menunggu pembayaran',
                                            } }}
                                        </span>
                                    </div>

                                    @if ($item->status === 'draft' || $item->status === 'challenge' || $item->status === 'pending')
                                        <a href="{{ route('PesananCustPreview', encrypt($item->id)) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bi bi-credit-card"></i>
                                            {{ $item->status === 'draft' ? 'Bayar' : 'Lanjutkan Pembayaran' }}
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if ($unpaidPesanans->count() > 3)
                            <a href="{{ route('PesananCustIndex') }}" class="small d-inline-block mt-2">
                                Lihat {{ $unpaidPesanans->count() - 3 }} pesanan lainnya
                            </a>
                        @endif
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-12">
                <form action="{{ route('ProductCustIndex') }}" method="GET">
                    {{-- pertahankan kategori yang sedang aktif saat mencari --}}
                    @if ($jenis)
                        <input type="hidden" name="jenis" value="{{ $jenis }}">
                    @endif

                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-end-0" placeholder="Cari produk..."
                            value="{{ request('search') }}">
                        @if (request('search'))
                            <a href="{{ route('ProductCustIndex', array_filter(['jenis' => $jenis])) }}"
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

        {{-- ===== FILTER KATEGORI ===== --}}
        @if ($jenisList->isNotEmpty())
            <div class="row mb-4">
                <div class="col-12">
                    <div class="category-pills">
                        <a href="{{ route('ProductCustIndex', array_filter(['search' => request('search')])) }}"
                            class="category-pill {{ !$jenis ? 'active' : '' }}">
                            Semua
                        </a>

                        @foreach ($jenisList as $j)
                            <a href="{{ route('ProductCustIndex', array_filter(['search' => request('search'), 'jenis' => $j])) }}"
                                class="category-pill {{ $jenis === $j ? 'active' : '' }}">
                                {{ ucfirst($j) }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="col-12 text-center text-muted py-5">
                Produk tidak ditemukan.
                <br>
                <a href="{{ route('ProductCustIndex') }}" class="btn btn-outline-success btn-sm mt-2">
                    Reset Filter
                </a>
            </div>
        @endif

        <div class="row">
            @foreach ($products as $product)
                @php
                    $pesanan = $pesanans[$product->id] ?? null;
                    $blocking = $blockingPesanans[$product->id] ?? null;
                    $isOwned = $blocking && $blocking->status === 'paid';
                    $isPending = $blocking && in_array($blocking->status, ['pending', 'challenge']);
                    $isDraft = !$blocking && $pesanan && $pesanan->status === 'draft';

                    // Satu ribbon saja, prioritas: dimiliki > menunggu bayar > dipesan (draft)
                    $ribbon = match (true) {
                        $isOwned => ['text' => 'Dimiliki', 'color' => '#198754'],
                        $isPending => ['text' => 'Menunggu', 'color' => '#d98e3b'],
                        $isDraft => ['text' => 'Dipesan', 'color' => '#969696'],
                        default => null,
                    };

                    $isWishlisted = in_array($product->id, $wishlistIds);
                @endphp

                <div class="col-md-3 col-6 mb-4">
                    <div class="card h-100 {{ $ribbon ? 'card-ribbon-wrap' : '' }}">

                        @if ($ribbon)
                            <div class="card-ribbon" style="background: {{ $ribbon['color'] }};">
                                {{ $ribbon['text'] }}
                            </div>
                        @endif

                        <div class="card-header bg-white">
                            <span class="fw-semibold font-display">{{ $product->name }}</span>
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between">
                            <img src="{{ asset('storage/product-photo/' . $product->gambar) }}" class="img-fluid mb-3"
                                style="max-height: 200px; width: 100%; object-fit: contain;" alt="{{ $product->name }}">
                            <div>
                                <p class="text-muted small mb-2">{{ Str::limit($product->description, 75) }}</p>
                                @if ($product->diskon > 0)
                                    <small class="text-muted text-decoration-line-through d-block">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </small>
                                @endif
                                Rp {{ number_format($product->final_price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="card-footer bg-white d-grid">
                            @if ($isOwned)
                                <a href="{{ route('dashboardCust', encrypt($blocking->id)) }}"
                                    class="btn btn-sm btn-success mb-2">
                                    <i class="bi bi-bar-chart-line"></i> Kelola Undangan
                                </a>
                                @php $bisaBeliUlang = $blocking->activeUntil()?->copy()->addDay(); @endphp
                                <small class="text-muted text-center">
                                    @if ($bisaBeliUlang)
                                        Bisa dipesan ulang mulai {{ $bisaBeliUlang->translatedFormat('d M Y') }}
                                    @else
                                        Sudah Anda miliki
                                    @endif
                                </small>
                            @elseif ($isPending)
                                <a href="{{ route('PesananCustPreview', encrypt($blocking->id)) }}"
                                    class="btn btn-sm btn-warning mb-2">
                                    <i class="bi bi-hourglass-split"></i> Lanjutkan Pembayaran
                                </a>
                            @elseif ($isDraft)
                                <a href="{{ route('PesananCustPreview', encrypt($pesanan->id)) }}"
                                    class="btn btn-sm btn-success mb-2">
                                    <i class="bi bi-credit-card"></i> Bayar
                                </a>
                            @else
                                <a href="{{ route('ProductCustShow', encrypt($product->id)) }}"
                                    class="btn btn-sm btn-outline-success mb-2">
                                    <i class="bi bi-cart-check"></i> Pesan
                                </a>
                                <form method="POST" action="{{ route('WishlistCustToggle', encrypt($product->id)) }}">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm w-100 {{ $isWishlisted ? 'btn-warning' : 'btn-outline-warning' }}">
                                        <i class="bi {{ $isWishlisted ? 'bi-star-fill' : 'bi-star' }}"></i> Wishlist
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
