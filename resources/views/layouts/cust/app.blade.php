<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niskala - Undangan Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --ink: #03381e;
            --canvas: #f5f6fa;
            --teal: #2f7a78;
            --teal-dim: #e4f0ef;
            --amber: #d98e3b;
            --amber-dim: #faf0e3;
            --coral: #d9564f;
            --coral-dim: #fbe9e8;
            --text: #1b2233;
            --muted: #6b7280;
            --beige: #e8e8e4;

            --bs-primary: #2f7a78;
            --bs-primary-rgb: 47, 122, 120;
        }

        body {
            background: var(--canvas);
            color: var(--text);
            font-family: 'Inter', sans-serif;
        }

        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .font-mono {
            font-family: 'IBM Plex Mono', monospace;
        }

        .text-muted-soft {
            color: var(--muted) !important;
        }

        /* ===== NAVBAR ===== */
        .navbar-harbor {
            background: var(--ink);
        }

        .navbar-harbor .navbar-brand {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .brand-mark {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: linear-gradient(135deg, var(--teal), #1f5453);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .navbar-harbor .nav-link {
            color: rgba(255, 255, 255, 0.62) !important;
            font-weight: 500;
            font-size: .9rem;
            padding: .9rem .8rem !important;
            position: relative;
        }

        .navbar-harbor .nav-link:hover {
            color: rgba(255, 255, 255, 0.9) !important;
        }

        .navbar-harbor .nav-link.active {
            color: #fff !important;
        }

        .navbar-harbor .nav-link.active::after {
            content: "";
            position: absolute;
            left: .8rem;
            right: .8rem;
            bottom: 0;
            height: 2px;
            background: var(--teal);
            border-radius: 2px 2px 0 0;
        }

        .nav-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: rgba(255, 255, 255, 0.8);
            position: relative;
        }

        .nav-icon-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .nav-avatar-btn {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: linear-gradient(135deg, #03381e, #0c6b3d);
            border: none;
            color: #fff;
            font-size: .8rem;
            font-weight: 600;
        }

        .notif-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--amber);
            border: 2px solid var(--ink);
        }

        .dropdown-menu {
            border-radius: 10px;
            border: 1px solid #e4e7ef;
            box-shadow: 0 12px 28px rgba(19, 27, 46, 0.14);
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: #fff;
            border-bottom: 1px solid #e4e7ef;
        }

        .page-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            letter-spacing: -.01em;
        }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid #e4e7ef;
            border-radius: 10px;
        }

        .stat-value {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 1.6rem;
            font-weight: 500;
        }

        .badge-delta-up {
            background: var(--teal-dim);
            color: var(--teal);
            font-family: 'IBM Plex Mono', monospace;
            font-weight: 500;
        }

        .badge-delta-down {
            background: var(--coral-dim);
            color: var(--coral);
            font-family: 'IBM Plex Mono', monospace;
            font-weight: 500;
        }

        .badge-paid {
            background: var(--teal-dim);
            color: var(--teal);
        }

        .badge-pending {
            background: var(--amber-dim);
            color: var(--amber);
        }

        .badge-failed {
            background: var(--coral-dim);
            color: var(--coral);
        }

        .badge-active {
            background: var(--teal-dim);
            color: var(--teal);
        }

        .badge-low {
            background: var(--amber-dim);
            color: var(--amber);
        }

        .table>thead>tr>th {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--muted);
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .btn-check-label {
            cursor: pointer;
        }

        .page-section {
            display: none;
        }

        .page-section.active {
            display: block;
            animation: fadeIn .2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bar-chart {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            height: 220px;
            padding: 1.5rem 1.25rem .5rem;
        }

        .bar-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            height: 100%;
            justify-content: flex-end;
        }

        .bar {
            width: 100%;
            border-radius: 6px 6px 0 0;
            background: var(--teal);
            cursor: pointer;
            transition: opacity .12s;
        }

        .bar:hover {
            opacity: .75;
        }

        .form-switch .form-check-input {
            width: 2.4em;
            height: 1.3em;
        }

        .form-switch .form-check-input:checked {
            background-color: var(--teal);
            border-color: var(--teal);
        }

        @media (max-width:991.98px) {
            .navbar-harbor .nav-link.active::after {
                display: none;
            }

            .navbar-harbor .nav-link.active {
                background: rgba(255, 255, 255, .06);
                border-radius: 6px;
            }
        }

        /* ===== BOTTOM NAV (mobile only) ===== */
        .bottom-nav {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1030;
            display: flex;
            background: var(--beige);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: env(safe-area-inset-bottom);
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.06), 0 -6px 16px rgba(0, 0, 0, 0.1);
        }

        .bottom-nav-link {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: .55rem 0 .5rem;
            color: var(--ink);
            text-decoration: none;
            font-size: .68rem;
            font-weight: 500;
            position: relative;
        }

        .bottom-nav-link i {
            font-size: 1.15rem;
        }

        .bottom-nav-link:hover {
            color: var(--ink);
        }

        .bottom-nav-link.active {
            color: var(--ink);
        }

        .bottom-nav-link.active::before {
            content: "";
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 28px;
            height: 2px;
            background: var(--teal);
            border-radius: 0 0 2px 2px;
        }

        @media (max-width:991.98px) {
            body {
                padding-bottom: 64px;
            }

            /* biar konten nggak ketutup bottom nav */
        }

        a.nav-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .nav-icon-btn.is-active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }
    </style>
</head>

<body>
    @php
        $notifUnread = auth()->user()->unreadNotifications()->count();
        $notifLatest = auth()->user()->notifications()->limit(8)->get();
    @endphp

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-harbor sticky-top py-0">
        <div class="container-fluid px-3" style="max-width:1400px;">
            <a class="navbar-brand" href="#" onclick="switchPage('dashboard');return false;">
                <img src="{{ asset('storage/logo.png') }}" alt="Logo" style="height:30px;">
            </a>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-none d-lg-flex" id="navTabs">
                    <li class="nav-item"><a class="nav-link {{ $title == 'Product' ? 'active' : '' }}"
                            href="{{ route('ProductCustIndex') }}" data-page="products">Produk</a></li>
                    <li class="nav-item"><a class="nav-link {{ $title == 'Pesanan' ? 'active' : '' }}"
                            href="{{ route('PesananCustIndex') }}" data-page="orders">Pesanan</a></li>

                </ul>

                <div class="d-flex align-items-center gap-2 py-2 py-lg-0">
                    <a href="{{ route('WishlistCustIndex') }}"
                        class="nav-icon-btn {{ $title == 'Wishlist' ? 'is-active' : '' }}"
                        title="Wishlist" aria-label="Wishlist">
                        <i class="bi {{ $title == 'Wishlist' ? 'bi-star-fill' : 'bi-star' }}"></i>
                    </a>
                    <div class="dropdown">
                        <button class="nav-icon-btn dropdown-toggle-no-caret" data-bs-toggle="dropdown" aria-expanded="false"
                            aria-label="Notifikasi">
                            <i class="bi bi-bell"></i>
                            @if ($notifUnread > 0)
                                <span class="notif-dot"></span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-0" style="width:330px;">
                            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                <span class="fw-semibold small">Notifikasi
                                    @if ($notifUnread > 0)
                                        <span class="badge bg-danger ms-1">{{ $notifUnread }}</span>
                                    @endif
                                </span>
                                @if ($notifUnread > 0)
                                    <form method="POST" action="{{ route('NotifCustReadAll') }}">
                                        @csrf
                                        <button class="btn btn-link btn-sm p-0 small text-decoration-none">Tandai semua dibaca</button>
                                    </form>
                                @endif
                            </div>

                            <div style="max-height:340px; overflow-y:auto;">
                                @forelse ($notifLatest as $n)
                                    <form method="POST" action="{{ route('NotifCustRead', $n->id) }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-100 text-start border-0 border-bottom d-flex gap-2 px-3 py-2 {{ $n->read_at ? 'bg-white opacity-75' : 'bg-light' }}">
                                            <i class="bi {{ $n->data['icon'] ?? 'bi-bell' }} text-{{ $n->data['color'] ?? 'secondary' }} mt-1"></i>
                                            <div class="small">
                                                <div class="fw-semibold">{{ $n->data['title'] ?? 'Notifikasi' }}</div>
                                                <div class="text-muted-soft">{{ $n->data['message'] ?? '' }}</div>
                                                <div class="font-mono text-muted-soft" style="font-size:.68rem;">
                                                    {{ $n->created_at->diffForHumans() }}</div>
                                            </div>
                                        </button>
                                    </form>
                                @empty
                                    <div class="text-center text-muted-soft small py-4">
                                        <i class="bi bi-bell-slash fs-4 d-block mb-1"></i> Belum ada notifikasi.
                                    </div>
                                @endforelse
                            </div>

                            <a href="{{ route('NotifCustIndex') }}"
                                class="d-block text-center small py-2 border-top text-decoration-none">Lihat semua</a>
                        </div>
                    </div>

                    <div class="dropdown">
                        <button class="nav-avatar-btn dropdown-toggle-no-caret" id="avatarBtn" data-bs-toggle="dropdown"
                            aria-expanded="false">{{ Str::limit(Auth::user()->name, 2, '') }}</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                           <li><a class="dropdown-item" href="{{ route('ProfilCustEdit') }}"><i
                                    class="bi bi-person me-2"></i>Profil Saya</a></li>
                            <li><a class="dropdown-item" href="{{ route('ProfilCustEdit') }}#password"><i
                                        class="bi bi-key me-2"></i>Ubah Password</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== BOTTOM NAV (mobile) ===== -->
    <nav class="bottom-nav d-lg-none">
        <a class="bottom-nav-link {{ $title == 'Product' ? 'active' : '' }}" href="{{ route('ProductCustIndex') }}">
            <i class="bi bi-box-seam"></i>
            <span>Produk</span>
        </a>
        <a class="bottom-nav-link {{ $title == 'Pesanan' ? 'active' : '' }}" href="{{ route('PesananCustIndex') }}">
            <i class="bi bi-receipt"></i>
            <span>Pesanan</span>
        </a>
        <a class="bottom-nav-link {{ $title == 'Wishlist' ? 'active' : '' }}" href="{{ route('WishlistCustIndex') }}">
            <i class="bi bi-star"></i>
            <span>Wishlist</span>
        </a>
        <a class="bottom-nav-link {{ $title == 'Notifikasi' ? 'active' : '' }}" href="{{ route('NotifCustIndex') }}">
            <i class="bi bi-bell"></i>
            @if ($notifUnread > 0)
                <span class="notif-dot" style="left:55%; right:auto; top:6px;"></span>
            @endif
            <span>Notifikasi</span>
        </a>
        <a class="bottom-nav-link {{ $title == 'Profil' ? 'active' : '' }}" href="{{ route('ProfilCustEdit') }}">
            <i class="bi bi-person"></i>
            <span>Profil</span>
        </a>
    </nav>

    <!-- ===== PAGE HEADER ===== -->
    {{-- <div class="page-header py-3">
  <div class="container-fluid px-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="max-width:1400px;">
    <div>
      <div class="small text-muted-soft mb-1">Admin / <b class="text-dark" id="breadcrumbTitle">Dashboard</b></div>
      <div class="page-title fs-4" id="pageTitle"></div>
    </div>
    <div class="d-flex gap-2 align-items-center flex-wrap" id="headerActions"></div>
  </div>
</div> --}}

    <div class="container-fluid px-3 py-4" style="max-width:1400px;">

        @yield('content')

    </div>

    <!-- ===== MODAL (Bootstrap native) ===== -->
    <div class="modal fade" id="itemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-display" id="modalTitle">Tambah Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalBody"></div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" onclick="submitModal()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TOAST (Bootstrap native) ===== -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastWrap"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /* ---------- notifications ---------- */
        const notifications = [{
                text: 'Pesanan <b>#ORD-8841</b> dikonfirmasi lunas.',
                time: '2 menit lalu',
                read: false
            },
            {
                text: 'Stok produk <b>Kemeja Linen</b> hampir habis.',
                time: '34 menit lalu',
                read: false
            },
            {
                text: 'Pelanggan baru <b>Nadia Putri</b> mendaftar.',
                time: '1 jam lalu',
                read: false
            },
            {
                text: 'Pembayaran <b>#ORD-8838</b> gagal diproses.',
                time: '3 jam lalu',
                read: true
            },
        ];

        function renderNotifs() {
            const list = document.getElementById('notifList');
            list.innerHTML = notifications.map((n, i) => `
        <div class="d-flex gap-2 px-3 py-2 border-bottom small ${n.read?'opacity-50':''}" style="cursor:pointer;" onclick="markRead(${i})">
        <i class="bi bi-circle-fill mt-1" style="font-size:.4rem;color:${n.read?'#c7cbdb':'var(--teal)'};"></i>
        <div><div>${n.text}</div><div class="font-mono text-muted-soft" style="font-size:.7rem;">${n.time}</div></div>
        </div>`).join('');
            const unread = notifications.filter(n => !n.read).length;
            document.getElementById('notifDot').style.display = unread > 0 ? 'block' : 'none';
        }

        function markRead(i) {
            notifications[i].read = true;
            renderNotifs();
        }

        function markAllRead() {
            notifications.forEach(n => n.read = true);
            renderNotifs();
            showToast('Semua notifikasi dibaca');
        }
        renderNotifs();

        /* ---------- order status filter ---------- */
        // function filterOrders(status, btn) {
        //     btn.parentElement.querySelectorAll('button').forEach(b => {
        //         b.classList.remove('btn-dark');
        //         b.classList.add('btn-outline-secondary');
        //     });
        //     btn.classList.remove('btn-outline-secondary');
        //     btn.classList.add('btn-dark');
        //     document.querySelectorAll('#ordersBody tr').forEach(row => {
        //         row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
        //     });
        // }

        // /* ---------- row removal ---------- */
        // function removeRow(btn) {
        //     const row = btn.closest('tr');
        //     row.style.opacity = '0.3';
        //     setTimeout(() => {
        //         row.remove();
        //         showToast('Item dihapus');
        //     }, 150);
        // }

        /* ---------- modal ---------- */
        const modalForms = {
            order: {
                title: 'Tambah Pesanan',
                body: `
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Nama Pelanggan</label><input type="text" class="form-control" placeholder="cth. Dewi Santoso"></div>
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Jumlah</label><input type="text" class="form-control" placeholder="cth. Rp 500.000"></div>
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Status</label><select class="form-select"><option>Lunas</option><option>Diproses</option><option>Gagal</option></select></div>`,
                success: 'Pesanan baru ditambahkan'
            },
            product: {
                title: 'Tambah Produk',
                body: `
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Nama Produk</label><input type="text" class="form-control" placeholder="cth. Jaket Denim"></div>
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Kategori</label><input type="text" class="form-control" placeholder="cth. Pakaian"></div>
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Stok</label><input type="number" class="form-control" placeholder="cth. 25"></div>
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Harga</label><input type="text" class="form-control" placeholder="cth. Rp 259.000"></div>`,
                success: 'Produk baru ditambahkan'
            },
            customer: {
                title: 'Tambah Pelanggan',
                body: `
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Nama</label><input type="text" class="form-control" placeholder="cth. Siti Rahma"></div>
        <div class="mb-3"><label class="form-label small fw-semibold text-muted-soft">Email</label><input type="email" class="form-control" placeholder="cth. siti.r@mail.com"></div>`,
                success: 'Pelanggan baru ditambahkan'
            }
        };
        let currentModalType = 'order';
        let itemModal;

        function openModal(type) {
            currentModalType = type;
            document.getElementById('modalTitle').textContent = modalForms[type].title;
            document.getElementById('modalBody').innerHTML = modalForms[type].body;
            itemModal = itemModal || new bootstrap.Modal(document.getElementById('itemModal'));
            itemModal.show();
        }

        function submitModal() {
            itemModal.hide();
            showToast(modalForms[currentModalType].success);
        }

        /* ---------- settings ---------- */
        function saveSettings() {
            const name = document.getElementById('settingName').value.trim();
            if (name) {
                const initials = name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
                document.getElementById('avatarBtn').textContent = initials;
            }
            showToast('Perubahan berhasil disimpan');
        }

        function switchPage() {
            showToast('Fitur ini belum tersedia');
        }

        /* ---------- toast (Bootstrap native) ---------- */
        function showToast(msg) {
            const wrap = document.getElementById('toastWrap');
            const el = document.createElement('div');
            el.className = 'toast align-items-center text-white border-0';
            el.style.background = 'var(--ink)';
            el.setAttribute('role', 'alert');
            el.innerHTML = `<div class="d-flex">
        <div class="toast-body small"><i class="bi bi-check-circle-fill me-2" style="color:var(--teal);"></i>${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
            wrap.appendChild(el);
            const t = new bootstrap.Toast(el, {
                delay: 2600
            });
            t.show();
            el.addEventListener('hidden.bs.toast', () => el.remove());
        }

        /* ---------- report chart ---------- */
        const chartData = [{
                m: 'Feb',
                v: 198
            }, {
                m: 'Mar',
                v: 221
            }, {
                m: 'Apr',
                v: 207
            }, {
                m: 'Mei',
                v: 245
            },
            {
                m: 'Jun',
                v: 262
            }, {
                m: 'Jul',
                v: 284
            }
        ];

        function buildChart() {
            const el = document.getElementById('barChart');
            const max = Math.max(...chartData.map(d => d.v));
            el.innerHTML = chartData.map(d => `
        <div class="bar-col">
        <div class="font-mono text-muted-soft" style="font-size:.7rem;">${d.v}jt</div>
        <div class="bar" style="height:${(d.v/max*100)}%" onclick="showToast('Pendapatan ${d.m}: Rp ${d.v}jt')"></div>
        <div class="text-muted-soft small">${d.m}</div>
        </div>`).join('');
        }

       
    </script>
</body>

</html>
