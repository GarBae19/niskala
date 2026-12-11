<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Analitik') — Niskala</title>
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
            --sidebar-w: 268px;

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

        /* ===== SIDEBAR (navbar kiri) ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: var(--ink);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-brand img {
            height: 30px;
            width: auto;
        }

        .sidebar-nav {
            flex: 1;
            padding: 18px 14px;
            overflow-y: auto;
        }

        .sidebar-nav .nav-section-label {
            font-family: 'IBM Plex Mono', monospace;
            font-size: .64rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255, 255, 255, .38);
            padding: 14px 10px 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255, 255, 255, .68);
            font-size: .88rem;
            font-weight: 500;
            margin-bottom: 2px;
            text-decoration: none;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .07);
        }

        .sidebar-link.active {
            color: #fff;
            background: var(--teal);
        }

        .sidebar-foot {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .sidebar-avatar {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--teal), #1f5453);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .78rem;
            font-weight: 600;
            flex-shrink: 0;
            color: #fff;
        }

        .sidebar-user .name {
            font-size: .85rem;
            font-weight: 600;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-user .role {
            font-size: .7rem;
            color: rgba(255, 255, 255, .5);
        }

        .sidebar-logout-btn {
            width: 100%;
            background: rgba(255, 255, 255, .08);
            border: none;
            color: rgba(255, 255, 255, .78);
            border-radius: 8px;
            padding: 8px;
            font-size: .82rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .sidebar-logout-btn:hover {
            background: var(--coral);
            color: #fff;
        }

        /* ===== TOPBAR (mobile only) ===== */
        .topbar-mobile {
            display: none;
            align-items: center;
            justify-content: space-between;
            background: var(--ink);
            color: #fff;
            padding: 12px 16px;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .topbar-mobile img {
            height: 26px;
        }

        .sidebar-toggle-btn {
            background: rgba(255, 255, 255, .12);
            border: none;
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 8px;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(3, 56, 30, .5);
            z-index: 1035;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* ===== CONTENT ===== */
        .content-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }

        .content-inner {
            padding: 30px 34px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content-wrap {
                margin-left: 0;
            }

            .topbar-mobile {
                display: flex;
            }

            .content-inner {
                padding: 22px 18px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <!-- ===== TOPBAR MOBILE ===== -->
    <div class="topbar-mobile">
        <a href="{{ route('ProductCustIndex') }}"
            class="d-flex align-items-center gap-2 text-white text-decoration-none">
            <img src="{{ asset('storage/logo.png') }}" alt="Niskala">
        </a>
        <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('storage/logo.png') }}" alt="Niskala Logo">
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Menu</div>

            <a href="{{ route('dashboardCust', encrypt($pesanan->id)) }}"
                class="sidebar-link {{ $title == 'Analitik Undangan' ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Analitik Undangan
            </a>

            <a href="{{ route('TamuCustIndex', encrypt($pesanan->id)) }}"
                class="sidebar-link {{ $title == 'Tamu Undangan' ? 'active' : '' }}">
                <i class="bi bi-people"></i> Tamu Undangan
            </a>

            @isset($pesanan)
                <div class="nav-section-label">Undangan Ini</div>
                <a href="{{ route('PesananCustPublicRender', $pesanan->public_token) }}" target="_blank"
                    class="sidebar-link">
                    <i class="bi bi-eye"></i> Lihat Undangan
                </a>
                <a href="{{ route('PesananCustCreate', [encrypt($pesanan->product_id), encrypt($pesanan->id)]) }}"
                    class="sidebar-link {{ $title == 'Edit Undangan' ? 'active' : '' }}">
                    <i class="bi bi-pencil"></i> Edit Undangan
                </a>
            @endisset

            <a href="{{ route('ProductCustIndex') }}" class="sidebar-link {{ $title == 'Produk' ? 'active' : '' }}">
                <i class="bi bi-box"></i> Produk
            </a>
        </nav>

        <div class="sidebar-foot">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ Str::limit(Auth::user()->name, 2, '') }}</div>
                <div>
                    <div class="name">{{ Auth::user()->name }}</div>
                    <div class="role">Pelanggan</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- ===== CONTENT ===== -->
    <div class="content-wrap">
        <div class="content-inner">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('sidebarToggle');

            function openSidebar() {
                sidebar.classList.add('show');
                overlay.classList.add('show');
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }

            toggleBtn?.addEventListener('click', function() {
                sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
            });

            overlay.addEventListener('click', closeSidebar);

            window.addEventListener('resize', function() {
                if (window.innerWidth > 991.98) closeSidebar();
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
