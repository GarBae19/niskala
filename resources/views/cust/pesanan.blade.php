@extends('layouts.cust.app')

@section('title', 'Pesanan')

@section('content')

    <style>
        .ini-card {
            overflow: visible !important;
        }

        /* Kalau butuh scroll horizontal tetap jalan di layar kecil,
                                         bisa kasih scroll hanya saat lebar tabel > container: */
        @media (max-width: 768px) {
            .ini-card {
                overflow-x: auto !important;
            }
        }
    </style>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- ================= PESANAN ================= -->
    <section class="page-section active" id="page-orders">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="fw-semibold font-display">Semua Pesanan</span>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="input-group input-group-sm" style="width: 220px;">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchInput" class="form-control" placeholder="Cari produk...">
                    </div>
                    <span class="text-muted small">Filter:</span>
                    <select id="statusFilter" class="form-select form-select-sm" style="width: auto;">
                        <option value="">All</option>
                        <option value="draft">Draft</option>
                        <option value="paid">Paid</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                    <select id="perPageSelect" class="form-select form-select-sm" style="width: auto;">
                        <option value="5">5 / hal</option>
                        <option value="10" selected>10 / hal</option>
                        <option value="25">25 / hal</option>
                        <option value="50">50 / hal</option>
                    </select>
                </div>
            </div>
            <div class="p-3 ini-card" style="max-height:60vh; overflow-y:auto;">
                <div class="row g-3" id="ordersBody">

                    @if (count($pesanans) === 0)
                        <div class="col-12 text-center text-muted py-5">
                            Belum ada pesanan. <br>
                            <a href="{{ route('ProductCustIndex') }}" class="btn btn-outline-success btn-sm mt-2">
                                <i class="bi bi-cart-check"></i> Pesan Sekarang
                            </a>
                        </div>
                    @endif

                    @foreach ($pesanans as $pesanan)
                        <div class="col-md-6 col-xl-4 order-card" data-status="{{ $pesanan->status }}"
                            data-search="{{ strtolower($pesanan->product->name) }}">

                            <div class="card border-0 shadow-sm h-100">

                                <div class="card-body">

                                    <div class="d-flex justify-content-between align-items-start">

                                        <div>
                                            <h6 class="mb-1 fw-bold">
                                                {{ $pesanan->product->name }}
                                            </h6>

                                            <small class="text-muted">
                                                {{ $pesanan->created_at->format('d M Y') }}
                                            </small>
                                        </div>

                                        <div class="dropdown">

                                            @if ($pesanan->status != 'cancel')
                                                <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    @if ($pesanan->status == 'paid')
                                                        {{-- Analytics, Tamu, Edit (tetap seperti sebelumnya) --}}
                                                         <li><a class="dropdown-item" href="{{ route('dashboardCust', encrypt($pesanan->id)) }}"><i class="bi bi-bar-chart-line"></i> Analitik</a></li>
                                                        <li><a class="dropdown-item" href="{{ route('TamuCustIndex', encrypt($pesanan->id)) }}"><i class="bi bi-people"></i> Tamu</a></li>
                                                        <li><a class="dropdown-item" href="{{ route('PesananCustCreate', [encrypt($pesanan->product_id), encrypt($pesanan->id)]) }}"><i class="bi bi-pencil"></i> Edit</a></li>
                                                    @else
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('PesananCustPreview', encrypt($pesanan->id)) }}">
                                                                <i class="bi bi-cash"></i>
                                                                {{ $pesanan->status == 'pending' ? 'Lanjutkan Pembayaran' : 'Bayar' }}
                                                            </a>
                                                        </li>

                                                        @if (in_array($pesanan->status, ['draft']))
                                                            {{-- Edit hanya untuk draft --}}
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('PesananCustCreate', [encrypt($pesanan->product_id), encrypt($pesanan->id)]) }}">
                                                                    <i class="bi bi-pencil"></i> Edit
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if (in_array($pesanan->status, ['draft', 'pending']))
                                                            <li>
                                                            <form method="POST" action="{{ route('PesananCustDelete', encrypt($pesanan->id)) }}"
                                                                    onsubmit="return confirm('Batalkan pesanan ini?')">
                                                                @csrf @method('DELETE')
                                                                <button class="dropdown-item text-danger"><i class="bi bi-x-circle"></i> Batalkan</button>
                                                            </form>
                                                            </li>
                                                        @endif
                                                    @endif
                                                </ul>
                                            @endif

                                        </div>

                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>

                                            <span
                                                class="badge {{ match ($pesanan->status) {
                                                    'paid' => 'badge-paid',
                                                    'pending' => 'badge-pending',
                                                    'failed', 'expired', 'cancel' => 'badge-failed',
                                                    default => 'bg-secondary',
                                                } }}">
                                                {{ ucfirst($pesanan->status) }}
                                            </span>

                                        </div>

                                        <h5 class="mb-0 text-success fw-bold">
                                            Rp {{ number_format($pesanan->gross_amount ?? $pesanan->product->final_price, 0, ',', '.') }}
                                        </h5>

                                    </div>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>
            </div>

            <!-- Pagination + info -->
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="text-muted small" id="paginationInfo"></span>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="paginationControls"></ul>
                </nav>
            </div>
        </div>
    </section>

    <script>
        (function() {
            const statusFilter = document.getElementById('statusFilter');
            const searchInput = document.getElementById('searchInput');
            const perPageSelect = document.getElementById('perPageSelect');
            const paginationInfo = document.getElementById('paginationInfo');
            const paginationEl = document.getElementById('paginationControls');

            const allRows = Array.from(document.querySelectorAll('#ordersBody .order-card'));
            let currentPage = 1;

            function getFilteredRows() {
                const status = statusFilter.value;
                const keyword = searchInput.value.trim().toLowerCase();

                return allRows.filter(row => {
                    const matchStatus = status === '' || row.getAttribute('data-status') === status;
                    const matchSearch = keyword === '' || (row.getAttribute('data-search') || '').includes(
                        keyword);
                    return matchStatus && matchSearch;
                });
            }

            function render() {
                // Hide all rows first
                allRows.forEach(card => card.classList.add('d-none'));

                const filtered = getFilteredRows();
                const perPage = parseInt(perPageSelect.value, 10);
                const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));

                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                const start = (currentPage - 1) * perPage;
                const end = start + perPage;
                const pageRows = filtered.slice(start, end);

                pageRows.forEach(card => card.classList.remove('d-none'));

                // Info text
                if (filtered.length === 0) {
                    paginationInfo.textContent = 'Tidak ada data ditemukan.';
                } else {
                    paginationInfo.textContent =
                        `Menampilkan ${start + 1}-${Math.min(end, filtered.length)} dari ${filtered.length} data`;
                }

                renderPagination(totalPages);
            }

            function renderPagination(totalPages) {
                paginationEl.innerHTML = '';
                if (totalPages <= 1) return;

                const createPageItem = (label, page, disabled = false, active = false) => {
                    const li = document.createElement('li');
                    li.className = `page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}`;
                    const a = document.createElement('a');
                    a.className = 'page-link';
                    a.href = '#';
                    a.textContent = label;
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (disabled) return;
                        currentPage = page;
                        render();
                    });
                    li.appendChild(a);
                    return li;
                };

                paginationEl.appendChild(createPageItem('«', currentPage - 1, currentPage === 1));

                for (let i = 1; i <= totalPages; i++) {
                    paginationEl.appendChild(createPageItem(i, i, false, i === currentPage));
                }

                paginationEl.appendChild(createPageItem('»', currentPage + 1, currentPage === totalPages));
            }

            statusFilter.addEventListener('change', () => {
                currentPage = 1;
                render();
            });
            searchInput.addEventListener('input', () => {
                currentPage = 1;
                render();
            });
            perPageSelect.addEventListener('change', () => {
                currentPage = 1;
                render();
            });

            render();


        })();
    </script>
@endsection
