@extends('layouts.cust.app')

@section('title', 'Wishlist')

@section('content')
    @include('partials.screenshot-guard')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <section class="page-section active">
        <div class="mb-3">
            <div class="font-display fs-4 fw-semibold">Wishlist Saya</div>
            <div class="text-muted-soft small">Produk yang kamu simpan untuk dipesan nanti.</div>
        </div>

        <div class="row">
            @forelse ($wishlists as $item)
                @php $product = $item->product; @endphp
                <div class="col-md-3 col-6 mb-4">
                    <div class="card h-100">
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

                        <div class="card-footer bg-white d-grid gap-2">
                            <a href="{{ route('ProductCustShow', encrypt($product->id)) }}"
                                class="btn btn-sm btn-outline-success">
                                <i class="bi bi-cart-check"></i> Pesan
                            </a>
                            <form method="POST" action="{{ route('WishlistCustToggle', encrypt($product->id)) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    Wishlist masih kosong.<br>
                    <a href="{{ route('ProductCustIndex') }}" class="btn btn-outline-success btn-sm mt-2">
                        <i class="bi bi-box-seam"></i> Lihat Produk
                    </a>
                </div>
            @endforelse
        </div>
    </section>
@endsection
