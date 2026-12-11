{{-- resources/views/cust/pesanan-preview.blade.php --}}
@extends('layouts.cust.app')

@section('title', 'Pembayaran')

@php
    $status = $pesanan->status;
    $isPaid = $status === 'paid';
    $isChallenge = $status === 'challenge';
    $canVoucher = in_array($status, ['draft', 'failed', 'expired']);
    $badgeClass = match ($status) {
        'paid' => 'badge-paid',
        'pending' => 'badge-pending',
        'failed', 'expired' => 'badge-failed',
        default => 'bg-secondary',
    };
    $payLabel = match ($status) {
        'pending' => 'Lanjutkan Pembayaran',
        'failed', 'expired' => 'Coba Bayar Lagi',
        default => 'Bayar Sekarang',
    };
    $voucherCode = $voucher->code ?? $pesanan->voucher_code;
@endphp

@section('content')
    @include('partials.screenshot-guard')

    <style>
        .preview-sticky {
            position: sticky;
            top: 76px;
        }

        .preview-stage {
            position: relative;
            /* acuan posisi iframe */
            overflow: hidden;
            /* iframe tidak boleh keluar dari stage */
            height: 78vh;
            min-height: 560px;
            background: #eef0f4;
        }

        .preview-stage iframe {
            position: absolute;
            top: 0;
            left: 0;
            border: 0;
            background: #fff;
            transform-origin: top left;
        }

        .preview-stage[data-device="mobile"] iframe {
            border-radius: 22px;
            box-shadow: 0 0 0 8px #1b2233, 0 12px 32px rgba(19, 27, 46, .25);
        }

        .preview-stage[data-device="desktop"] iframe {
            border-radius: 4px;
            box-shadow: 0 4px 16px rgba(19, 27, 46, .15);
        }

        .preview-loading {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .85);
        }

        .device-toggle {
            display: flex;
            gap: 2px;
            padding: 3px;
            background: #f1f3f7;
            border-radius: 8px;
        }

        .device-btn {
            border: none;
            background: transparent;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: .75rem;
            font-weight: 600;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all .15s ease;
        }

        .device-btn.active {
            background: #fff;
            color: var(--bs-primary, #2f7a78);
            box-shadow: 0 1px 3px rgba(19, 27, 46, .12);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: .9rem;
        }

        @media (max-width: 991.98px) {
            .preview-sticky {
                position: static;
            }
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-3">
        <a href="{{ route('PesananCustIndex') }}"
            class="small text-decoration-none text-muted-soft d-inline-flex align-items-center gap-1 mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
        <div class="font-display fs-4 fw-semibold">Pembayaran</div>
        <div class="text-muted-soft small">Periksa pratinjau undangan di samping, lalu selesaikan pembayaran.</div>
    </div>

    <div class="row g-4">

        {{-- ================= KIRI: FORM PEMBAYARAN ================= --}}
        <div class="col-lg-5 order-2 order-lg-1">
            <div class="card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold font-display">Ringkasan Pesanan</span>
                    <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                </div>

                <div class="card-body">
                    {{-- Produk --}}
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <img src="{{ asset('storage/product-photo/' . $pesanan->product->gambar) }}"
                            alt="{{ $pesanan->product->name }}" class="rounded border"
                            style="width:64px;height:64px;object-fit:cover;">
                        <div>
                            <div class="fw-semibold">{{ $pesanan->product->name }}</div>
                            <div class="small text-muted-soft">
                                Dibuat {{ $pesanan->created_at->translatedFormat('d M Y') }}
                            </div>
                        </div>
                    </div>

                    @if ($status === 'draft')
                        <a href="{{ route('PesananCustCreate', [encrypt($pesanan->product_id), encrypt($pesanan->id)]) }}"
                            class="btn btn-sm btn-outline-secondary mb-3">
                            <i class="bi bi-pencil"></i> Edit Data Undangan
                        </a>
                    @endif

                    <hr>

                    {{-- Voucher --}}
                    @if (session('voucher_error'))
                        <div class="alert alert-danger py-2 small">{{ session('voucher_error') }}</div>
                    @endif
                    @if (!empty($voucherError))
                        <div class="alert alert-warning py-2 small">
                            Voucher tidak dapat dipakai: {{ $voucherError }} Lepas voucher untuk melanjutkan.
                        </div>
                    @endif

                    <label class="form-label small fw-semibold text-muted">Kode Voucher</label>
                    @if ($canVoucher)
                        @if ($voucher || $pesanan->voucher_id)
                            <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-3">
                                <span class="badge badge-paid">
                                    <i class="bi bi-ticket-perforated"></i> {{ $voucherCode }}
                                </span>
                                <form method="POST"
                                    action="{{ route('PesananCustVoucherRemove', encrypt($pesanan->id)) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-link text-danger p-0">Lepas</button>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('PesananCustVoucherApply', encrypt($pesanan->id)) }}"
                                class="input-group mb-3">
                                @csrf
                                <input type="text" name="code" class="form-control text-uppercase"
                                    placeholder="Masukkan kode voucher" maxlength="50" required>
                                <button class="btn btn-outline-success">Pakai</button>
                            </form>
                        @endif
                    @else
                        <div class="small text-muted-soft mb-3">
                            {{ $voucherCode ? 'Voucher ' . $voucherCode . ' terpakai pada transaksi ini.' : 'Voucher tidak dipakai.' }}
                        </div>
                    @endif

                    {{-- Rincian harga --}}
                    <div class="d-flex flex-column gap-2 font-mono">
                        <div class="summary-row">
                            <span class="text-muted-soft">Harga produk</span>
                            <span>Rp {{ number_format($pesanan->product->price, 0, ',', '.') }}</span>
                        </div>
                        @if ($productDiscount > 0)
                            <div class="summary-row text-success">
                                <span>Diskon produk</span>
                                <span>− Rp {{ number_format($productDiscount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ($discount > 0)
                            <div class="summary-row text-success">
                                <span>Diskon {{ $voucherCode ? '(' . $voucherCode . ')' : '' }}</span>
                                <span>− Rp {{ number_format($discount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <hr class="my-1">
                        <div class="summary-row fw-semibold fs-5">
                            <span>Total</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white">
                    @if ($isPaid)
                        <div class="text-success fw-semibold mb-2">
                            <i class="bi bi-check-circle-fill"></i> Pembayaran sudah diterima
                        </div>
                        <a href="{{ route('dashboardCust', encrypt($pesanan->id)) }}" class="btn btn-success w-100">
                            <i class="bi bi-bar-chart-line"></i> Kelola Undangan
                        </a>
                    @elseif ($isChallenge)
                        <div class="alert alert-info py-2 small mb-0">
                            <i class="bi bi-shield-check"></i> Pembayaran sedang diverifikasi. Mohon tunggu.
                        </div>
                    @else
                        @if (config('services.payment.mode') === 'whatsapp')
                            <div class="border rounded p-3 mb-3 bg-light">
                                <div class="small fw-semibold mb-2">
                                    <i class="bi bi-bank"></i> Transfer ke rekening berikut
                                </div>
                                <div class="small text-muted-soft">{{ config('services.payment.bank_name') }}</div>
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="font-mono fs-5 fw-semibold" id="accNumber">{{ config('services.payment.account_number') }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="copyAcc">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                                <div class="small">a.n. {{ config('services.payment.account_name') }}</div>
                                <div class="small text-muted-soft mt-2">
                                    Transfer sesuai total <b>Rp {{ number_format($total, 0, ',', '.') }}</b>, lalu klik tombol di bawah
                                    untuk mengirim bukti transfer via WhatsApp.
                                </div>
                            </div>
                        @endif
                        <button class="btn btn-success w-100 py-2" id="payButton"
                            data-pay-url="{{ route('PesananCustPay', encrypt($pesanan->id)) }}"
                            data-label="{{ $payLabel }}">
                            <i class="bi bi-credit-card"></i> {{ $payLabel }}
                            &middot; Rp {{ number_format($total, 0, ',', '.') }}
                        </button>
                        <div class="small text-muted-soft text-center mt-2">
                            <i class="bi bi-lock"></i> Pembayaran diproses aman melalui Midtrans
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tombol buka pratinjau (hanya mobile) --}}
            <button class="btn btn-outline-secondary w-100 mt-3 d-lg-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#previewPanel" aria-expanded="true">
                <i class="bi bi-eye"></i> Tampilkan / Sembunyikan Pratinjau
            </button>
        </div>

        {{-- ================= KANAN: LIVE PREVIEW (TERPISAH) ================= --}}
        <div class="col-lg-7 order-1 order-lg-2">
            <div class="collapse show d-lg-block" id="previewPanel">
                <div class="card preview-sticky">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="fw-semibold font-display">Pratinjau Langsung</span>

                        <div class="d-flex align-items-center gap-2">
                            <div class="device-toggle" id="deviceToggle" role="group" aria-label="Ukuran tampilan">
                                <button type="button" class="device-btn" data-device="desktop" title="Tampilan desktop">
                                    <i class="bi bi-display"></i> Desktop
                                </button>
                                <button type="button" class="device-btn active" data-device="mobile"
                                    title="Tampilan mobile">
                                    <i class="bi bi-phone"></i> Mobile
                                </button>
                            </div>
                            <button type="button" class="btn btn-sm btn-light" id="reloadPreview" title="Muat ulang">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                            @if ($isPaid)
                                <a href="{{ route('PesananCustRender', encrypt($pesanan->id)) }}" target="_blank"
                                    rel="noopener" class="btn btn-sm btn-light" title="Buka di tab baru">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="preview-stage" id="previewWrap" data-device="mobile">
                        <div class="preview-loading" id="previewLoading">
                            <div class="spinner-border spinner-border-sm text-success me-2"></div>
                            <span class="small text-muted-soft">Memuat pratinjau...</span>
                        </div>
                        <iframe id="previewFrame" src="{{ route('PesananCustRender', encrypt($pesanan->id)) }}"
                            title="Pratinjau undangan" sandbox="allow-scripts allow-forms"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Snap.js: ganti otomatis sesuai MIDTRANS_IS_PRODUCTION --}}
    <script
        src="{{ config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        document.getElementById('copyAcc')?.addEventListener('click', function () {
            navigator.clipboard.writeText(document.getElementById('accNumber').textContent.trim());
            this.innerHTML = '<i class="bi bi-check2"></i>';
            setTimeout(() => this.innerHTML = '<i class="bi bi-clipboard"></i>', 1500);
        });
        document.addEventListener('DOMContentLoaded', function() {
            //* ============ LIVE PREVIEW ============ */
            const frame = document.getElementById('previewFrame');
            const stage = document.getElementById('previewWrap');
            const loading = document.getElementById('previewLoading');
            const reload = document.getElementById('reloadPreview');
            const deviceBtns = document.querySelectorAll('[data-device]');
            const frameSrc = frame.getAttribute('src');

            let deviceMode = 'mobile';
            const MOBILE_SIZE = {
                w: 375,
                h: 780
            }; // rasio ponsel (~9:19)
            const DESKTOP_W = 1280;

            function applyDeviceMode() {
                stage.dataset.device = deviceMode;

                const cw = stage.clientWidth;
                const ch = stage.clientHeight;
                if (!cw || !ch) return; // panel sedang disembunyikan (collapse)

                const pad = 16; // ruang untuk bingkai ponsel
                let vw, vh, scale;

                if (deviceMode === 'mobile') {
                    vw = MOBILE_SIZE.w;
                    vh = MOBILE_SIZE.h;
                    scale = Math.min(1, (cw - pad * 2) / vw, (ch - pad * 2) / vh);
                } else {
                    vw = DESKTOP_W;
                    scale = Math.min(1, cw / vw);
                    vh = ch / scale; // desktop mengisi tinggi panel
                }

                frame.style.width = vw + 'px';
                frame.style.height = vh + 'px';
                frame.style.transform = `scale(${scale})`;
                frame.style.left = ((cw - vw * scale) / 2) + 'px';
                frame.style.top = ((ch - vh * scale) / 2) + 'px'; // dipusatkan vertikal
            }

            deviceBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    deviceMode = btn.dataset.device;
                    deviceBtns.forEach(b => b.classList.toggle('active', b === btn));
                    applyDeviceMode();
                });
            });

            // Hitung ulang saat ukuran panel berubah (resize, collapse dibuka, dll.)
            new ResizeObserver(applyDeviceMode).observe(stage);
            applyDeviceMode();

            frame.addEventListener('load', () => loading.classList.add('d-none'));

            reload.addEventListener('click', () => {
                loading.classList.remove('d-none');
                frame.src = frameSrc; // paksa muat ulang
            });

            /* ============ PEMBAYARAN ============ */
            const payButton = document.getElementById('payButton');
            if (!payButton) return;

            const originalHtml = payButton.innerHTML;
            const resetButton = () => {
                payButton.disabled = false;
                payButton.innerHTML = originalHtml;
            };

            payButton.addEventListener('click', function() {
                payButton.disabled = true;
                payButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

                fetch(payButton.dataset.payUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                    })
                    .then(res => res.json().catch(() => ({})))
                    .then(data => {
                        resetButton();

                        if (data.already_paid) {
                            window.location.reload();
                            return;
                        }

                        if (data.whatsapp_url) {
                            window.location.href = data.whatsapp_url;
                            return;
                        }


                        if (!data.snap_token) {
                            alert(data.message || 'Gagal memulai pembayaran.');
                            return;
                        }

                        snap.pay(data.snap_token, {
                            onSuccess: () => window.location.reload(),
                            onPending: () => window.location.reload(),
                            onError: () => alert('Pembayaran gagal, silakan coba lagi.'),
                            onClose: () => {}, // popup ditutup tanpa bayar, tidak perlu aksi
                        });
                    })
                    .catch(() => {
                        resetButton();
                        alert('Terjadi kesalahan, silakan coba lagi.');
                    });
            });
        });
    </script>
@endsection
