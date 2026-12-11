<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} — Niskala Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root { --ink:#03381e; --teal:#2f7a78; --bs-primary:#2f7a78; --bs-primary-rgb:47,122,120; --w:250px; }
        body { background:#f5f6fa; }
        .sidebar { position:fixed; inset:0 auto 0 0; width:var(--w); background:var(--ink); display:flex; flex-direction:column; z-index:1040; transition:transform .3s; }
        .sidebar .brand { padding:20px; border-bottom:1px solid rgba(255,255,255,.08); }
        .sidebar .brand img { height:30px; }
        .sidebar nav { flex:1; padding:14px; overflow-y:auto; }
        .sidebar a.lnk { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; color:rgba(255,255,255,.7); text-decoration:none; font-size:.9rem; margin-bottom:2px; }
        .sidebar a.lnk:hover { color:#fff; background:rgba(255,255,255,.07); }
        .sidebar a.lnk.active { color:#fff; background:var(--teal); }
        .sidebar .foot { padding:14px; border-top:1px solid rgba(255,255,255,.08); color:#fff; font-size:.85rem; }
        .content { margin-left:var(--w); padding:28px 32px; }
        .topbar { display:none; background:var(--ink); padding:10px 14px; position:sticky; top:0; z-index:1030; }
        .card { border:1px solid #e4e7ef; border-radius:10px; }
        .table > thead > tr > th { font-size:.72rem; text-transform:uppercase; letter-spacing:.04em; color:#6b7280; }
        @media (max-width: 991.98px) {
            .sidebar { transform:translateX(-100%); } .sidebar.show { transform:none; }
            .content { margin-left:0; padding:20px 14px; } .topbar { display:flex; justify-content:space-between; align-items:center; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php $openIssues = \App\Models\PaymentIssue::where('status', 'open')->count(); @endphp

<div class="topbar">
    <img src="{{ asset('storage/logo.png') }}" alt="Niskala" style="height:26px">
    <button class="btn btn-sm btn-outline-light" onclick="document.getElementById('sb').classList.toggle('show')"><i class="bi bi-list"></i></button>
</div>

<aside class="sidebar" id="sb">
    <div class="brand"><img src="{{ asset('storage/logo.png') }}" alt="Niskala"></div>
    <nav>
        <a class="lnk {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="lnk {{ request()->routeIs('admin.issues.*') ? 'active' : '' }}" href="{{ route('admin.issues.index') }}">
            <i class="bi bi-exclamation-triangle"></i> Masalah Pembayaran
            @if ($openIssues > 0)<span class="badge bg-danger ms-auto">{{ $openIssues }}</span>@endif
        </a>
        <a class="lnk {{ request()->routeIs('admin.pesanans.*') ? 'active' : '' }}" href="{{ route('admin.pesanans.index') }}"><i class="bi bi-receipt"></i> Pesanan</a>
        <a class="lnk {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Produk</a>
        <a class="lnk {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}" href="{{ route('admin.vouchers.index') }}"><i class="bi bi-ticket-perforated"></i> Voucher</a>
        <a class="lnk {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> User</a>
    </nav>
    <div class="foot">
        <div class="mb-2">{{ Auth::user()->name }} <small class="text-white-50">· Admin</small></div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</aside>

<main class="content">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>