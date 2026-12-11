{{-- resources/views/cust/product-customize.blade.php --}}
@extends(!empty($pesanan) ? 'layouts.cust.dashboard' : 'layouts.cust.app')


@section('title', 'Kustomisasi')

@php
    // ====== Pengelompokan field otomatis ke dalam step ======
    // Tambah/ubah kata kunci di sini kalau ada field baru yang perlu dikelompokkan.
    $stepDefs = [
        'mempelai' => [
            'label' => 'Mempelai',
            'icon' => 'bi-people',
            'keywords' => ['nama_pria', 'nama_wanita', 'inisial_', 'nama_ayah', 'nama_ibu', 'anak_ke'],
        ],
        'acara' => [
            'label' => 'Acara & Lokasi',
            'icon' => 'bi-calendar-event',
            'keywords' => ['tanggal_', 'waktu_', 'tempat_', 'alamat_', 'tautan_peta', 'hari_', 'nama_provinsi'],
        ],
        'cerita' => [
            'label' => 'Cerita & Galeri',
            'icon' => 'bi-images',
            'keywords' => ['kutipan', 'foto_', 'nama_pasangan', 'cerita_items'],
        ],
        'lainnya' => [
            'label' => 'Rekening & Selesai',
            'icon' => 'bi-flag',
            'keywords' => [], // fallback / tampung sisanya
        ],
    ];

    $groupedFields = array_fill_keys(array_keys($stepDefs), []);

    foreach ($fields as $field => $type) {
        $placed = false;
        foreach ($stepDefs as $stepKey => $def) {
            if ($stepKey === 'lainnya') {
                continue;
            }
            foreach ($def['keywords'] as $kw) {
                if (str_contains($field, $kw)) {
                    $groupedFields[$stepKey][$field] = $type;
                    $placed = true;
                    break 2;
                }
            }
        }
        if (!$placed) {
            $groupedFields['lainnya'][$field] = $type;
        }
    }

    // Urutan prioritas di dalam tiap step:
    // 1) Semua field terkait "akad" dulu (iso -> waktu selesai -> tempat/alamat/tautan peta)
    // 2) Baru semua field terkait "resepsi" (dengan urutan sub-prioritas yang sama)
    // 3) Field lain (mis. nama_provinsi) di paling bawah
    $fieldPriority = function (string $field): array {
        if (str_contains($field, 'akad')) {
            $group = 0;
        } elseif (str_contains($field, 'resepsi')) {
            $group = 1;
        } else {
            $group = 2;
        }

        if (str_contains($field, '_iso')) {
            $sub = 0;
        } elseif (str_contains($field, 'waktu_') && str_contains($field, 'selesai')) {
            $sub = 1;
        } else {
            $sub = 2;
        }

        return [$group, $sub];
    };

    foreach ($groupedFields as $stepKey => &$groupFields) {
        uksort($groupFields, function ($a, $b) use ($fieldPriority) {
            return $fieldPriority($a) <=> $fieldPriority($b);
        });
    }
    unset($groupFields);

    // Buang step yang kosong (biar stepper tidak menampilkan langkah tanpa field)
    $activeSteps = [];
    foreach ($stepDefs as $stepKey => $def) {
        if (!empty($groupedFields[$stepKey])) {
            $activeSteps[$stepKey] = $def;
        }
    }
@endphp

@section('content')
    @include('partials.screenshot-guard')

    <section class="page-section active">

        {{-- ===== TAB MOBILE (hanya tampil < md) ===== --}}
        <div class="mobile-tabs d-md-none" id="mobileTabs">
            <button type="button" class="mobile-tab-btn active" data-mobile-tab-btn="form">
                <i class="bi bi-pencil-square"></i> Isi Data
            </button>
            <button type="button" class="mobile-tab-btn" data-mobile-tab-btn="preview">
                <i class="bi bi-phone"></i> Pratinjau
            </button>
        </div>

        <div class="row g-4" id="customizeRow" data-mobile-tab="form">
            <div class="col-md-7" id="previewCol">
                <div class="card h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="fw-semibold font-display">Pratinjau Langsung</span>

                        <div class="d-flex align-items-center gap-2">
                            {{-- Toggle device (hanya desktop, di HP pratinjau sudah mode mobile) --}}
                            <div class="device-toggle" id="deviceToggle" role="tablist">
                                <button type="button" class="device-btn" data-device="desktop" title="Tampilan desktop">
                                    <i class="bi bi-display"></i> Desktop
                                </button>
                                <button type="button" class="device-btn active" data-device="mobile"
                                    title="Tampilan mobile">
                                    <i class="bi bi-phone"></i> Mobile
                                </button>
                                <button type="button" class="btn btn-sm btn-light" id="reloadPreview"
                                    title="Muat ulang pratinjau" aria-label="Muat ulang pratinjau">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                            <span class="badge bg-light text-dark border d-none d-md-inline">{{ $product->name }}</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="preview-frame-wrap" id="previewWrap" data-device="mobile">
                            <iframe id="previewFrame" sandbox="allow-scripts"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5" id="formCol">
                <div class="card">
                    {{-- ... isi card form tetap sama persis seperti sebelumnya ... --}}
                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
                        @endif

                        @if (!is_null($dateChangesLeft))
                            <div class="alert alert-info py-2 small">
                                <i class="bi bi-info-circle"></i>
                                Sisa perubahan tanggal acara: <b>{{ $dateChangesLeft }}x</b> dari
                                {{ \App\Models\Pesanan::MAX_DATE_CHANGES }}.
                                @if ($activeUntil)
                                    Undangan aktif sampai <b>{{ $activeUntil->translatedFormat('d F Y') }}</b>.
                                @endif
                            </div>
                        @endif

                        {{-- ================= STEPPER HEADER ================= --}}
                        <div class="stepper mb-4" id="stepperHeader">
                            @foreach ($activeSteps as $stepKey => $def)
                                <div class="step-item" data-step-index="{{ $loop->index }}">
                                    <div class="step-circle">
                                        <i class="bi {{ $def['icon'] }}"></i>
                                    </div>
                                    <div class="step-label">{{ $def['label'] }}</div>
                                </div>
                                @if (!$loop->last)
                                    <div class="step-line"></div>
                                @endif
                            @endforeach
                        </div>
                        <form method="POST" action="{{ route('PesananCustStore', [encrypt($product->id), $pesananId]) }}"
                            enctype="multipart/form-data" id="customizeForm">
                            @csrf

                            @if (count($activeSteps) === 0)
                                <p class="text-muted small">Template ini tidak memiliki bagian yang bisa dikustomisasi.</p>
                            @endif

                            @foreach ($activeSteps as $stepKey => $def)
                                <div class="form-step {{ $loop->first ? '' : 'd-none' }}"
                                    data-step-index="{{ $loop->index }}">

                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <i class="bi {{ $def['icon'] }} text-primary"></i>
                                        <span class="fw-semibold font-display">{{ $def['label'] }}</span>
                                    </div>

                                    @foreach ($groupedFields[$stepKey] as $field => $type)
                                        @if ($field === 'cerita_items_json')
                                            {{-- Repeater tetap sama, tapi hidden input diisi lewat JS (lihat bawah) --}}
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold text-muted">Kisah Kami (Cerita
                                                    Perjalanan)</label>
                                                <div id="ceritaRepeater" class="d-flex flex-column gap-2"></div>
                                                <button type="button" class="btn btn-outline-success btn-sm mt-2"
                                                    id="addCeritaBtn">
                                                    <i class="bi bi-plus-circle"></i> Tambah Cerita
                                                </button>
                                                <input type="hidden" name="cerita_items_json"
                                                    data-field="cerita_items_json" class="preview-input"
                                                    id="ceritaItemsInput">
                                            </div>
                                        @else
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold text-muted">
                                                    @if ($field === 'tanggal_akad_iso')
                                                        Tanggal &amp; Jam Akad
                                                    @elseif($field === 'tanggal_resepsi_iso')
                                                        Tanggal &amp; Jam Resepsi
                                                    @else
                                                        {{ ucwords(str_replace('_', ' ', $field)) }}
                                                    @endif
                                                </label>

                                                @if ($type === 'textarea')
                                                    <textarea name="{{ $field }}" data-field="{{ $field }}" class="form-control preview-input"
                                                        rows="3">{{ old($field, $oldDataDisplay[$field] ?? '') }}</textarea>
                                                @elseif($type === 'file')
                                                    <input type="file" name="{{ $field }}" accept="image/*"
                                                        class="form-control preview-file" data-field="{{ $field }}">

                                                    {{-- flag: 1 = foto lama dihapus saat disimpan --}}
                                                    <input type="hidden" name="hapus_{{ $field }}" value="0"
                                                        class="preview-remove-flag" data-field="{{ $field }}">

                                                    <div class="preview-thumb-wrap d-flex align-items-center gap-2 mt-2 {{ empty($oldDataDisplay[$field]) ? 'd-none' : '' }}"
                                                        data-field="{{ $field }}">
                                                        <img class="preview-thumb rounded" style="max-height:80px;"
                                                            src="{{ $oldDataDisplay[$field] ?? '' }}">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger preview-remove-btn"
                                                            data-field="{{ $field }}">
                                                            <i class="bi bi-trash"></i> Hapus
                                                        </button>
                                                    </div>
                                                @else
                                                    <input type="{{ $type }}" name="{{ $field }}"
                                                        data-field="{{ $field }}"
                                                        class="form-control preview-input"
                                                        value="{{ old($field, $oldDataDisplay[$field] ?? '') }}"
                                                        {{ !empty($dateLocked) && str_ends_with($field, '_iso') ? 'readonly' : '' }}>

                                                    @if (!empty($dateLocked) && str_ends_with($field, '_iso'))
                                                        <div class="form-text text-danger">Batas perubahan tanggal sudah
                                                            habis.</div>
                                                    @endif
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach

                                    {{-- ===== Navigasi step ===== --}}
                                    <div class="d-flex justify-content-between mt-4 pt-2 border-top">
                                        @if (!$loop->first)
                                            <button type="button" class="btn btn-outline-secondary btn-sm step-prev">
                                                <i class="bi bi-arrow-left"></i> Kembali
                                            </button>
                                        @else
                                            <span></span>
                                        @endif

                                        @if (!$loop->last)
                                            <button type="button" class="btn btn-success btn-sm step-next">
                                                Lanjut <i class="bi bi-arrow-right"></i>
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-check2-circle"></i> Simpan &amp; Lihat Undangan
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* ================= STEPPER ================= */
        .stepper {
            display: flex;
            align-items: flex-start;
            gap: 0;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            flex: 0 0 auto;
            width: 74px;
        }

        .step-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9ecef;
            color: #adb5bd;
            font-size: .95rem;
            border: 2px solid #e9ecef;
            transition: all .25s ease;
        }

        .step-label {
            font-size: .68rem;
            text-align: center;
            color: #adb5bd;
            font-weight: 600;
            line-height: 1.2;
            transition: color .25s ease;
        }

        .step-line {
            flex: 1 1 auto;
            height: 2px;
            background: #e9ecef;
            margin-top: 17px;
            transition: background .25s ease;
        }

        /* step selesai (sudah dilewati) */
        .step-item.completed .step-circle {
            background: var(--bs-primary, #2f7a78);
            border-color: var(--bs-primary, #2f7a78);
            color: #fff;
        }

        .step-item.completed .step-label {
            color: var(--bs-primary, #2f7a78);
        }

        .step-item.completed+.step-line {
            background: var(--bs-primary, #2f7a78);
        }

        /* step aktif */
        .step-item.active .step-circle {
            background: #fff;
            border-color: var(--bs-primary, #2f7a78);
            color: var(--bs-primary, #2f7a78);
            box-shadow: 0 0 0 3px rgba(47, 122, 120, 0.15);
        }

        .step-item.active .step-label {
            color: var(--bs-primary, #2f7a78);
        }

        .form-step {
            animation: stepFade .2s ease;
        }

        @keyframes stepFade {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ================= REPEATER CERITA ================= */
        .cerita-row {
            position: relative;
            border: 1px solid #e4e7ef;
            border-radius: 10px;
            padding: 14px 14px 10px;
            background: #fafbfc;
        }

        .cerita-row .cerita-remove {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 26px;
            height: 26px;
            border: none;
            border-radius: 50%;
            background: #fbe9e8;
            color: #d9564f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .85rem;
            line-height: 1;
        }

        .cerita-row .cerita-remove:hover {
            background: #d9564f;
            color: #fff;
        }

        .cerita-row label {
            font-size: .68rem;
            color: #6b7280;
            margin-bottom: 2px;
            display: block;
        }

        .cerita-row input,
        .cerita-row textarea {
            width: 100%;
            font-size: .85rem;
            border: 1px solid #e4e7ef;
            border-radius: 6px;
            padding: 6px 8px;
            margin-bottom: 8px;
        }

        .cerita-row textarea {
            min-height: 56px;
            resize: vertical;
        }

        .cerita-empty-hint {
            font-size: .8rem;
            color: #9aa1ab;
            font-style: italic;
        }

        /* ================= TAB MOBILE ================= */
        .preview-frame-wrap {
            width: 100%;
            height: 700px;
        }

        .mobile-tabs {
            display: flex;
            gap: 6px;
            padding: 6px;
            margin-bottom: 14px;
            background: #fff;
            border: 1px solid #e4e7ef;
            border-radius: 12px;
            position: sticky;
            top: 56px;
            /* di bawah navbar sticky */
            z-index: 1020;
            box-shadow: 0 4px 12px rgba(19, 27, 46, .06);
        }

        .mobile-tab-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 9px 10px;
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 600;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all .2s ease;
        }

        .mobile-tab-btn.active {
            background: var(--bs-primary, #2f7a78);
            color: #fff;
        }

        @media (max-width: 767.98px) {

            /* hanya satu panel yang tampil */
            #customizeRow[data-mobile-tab="form"] #previewCol,
            #customizeRow[data-mobile-tab="preview"] #formCol {
                display: none;
            }

            /* iframe mengisi layar (dikurangi navbar, tab, dan bottom nav) */
            .preview-frame-wrap {
                height: calc(100dvh - 250px);
                min-height: 420px;
            }
        }

        /* ================= DEVICE PREVIEW ================= */
        .preview-frame-wrap {
            position: relative;
            width: 100%;
            height: 700px;
            overflow: hidden;
            background: #fff;
            transition: background .2s ease;
        }

        .preview-frame-wrap iframe {
            border: 0;
            background: #fff;
            display: block;
        }

        /* Mode mobile & desktop (hanya layar >= md): iframe diposisikan lewat JS */
        .preview-frame-wrap[data-device="mobile"],
        .preview-frame-wrap[data-device="desktop"] {
            background: #eef0f4;
        }

        .preview-frame-wrap[data-device="mobile"] iframe,
        .preview-frame-wrap[data-device="desktop"] iframe {
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: top left;
        }

        .preview-frame-wrap[data-device="mobile"] iframe {
            border-radius: 22px;
            box-shadow: 0 0 0 8px #1b2233, 0 12px 32px rgba(19, 27, 46, .25);
        }

        .preview-frame-wrap[data-device="desktop"] iframe {
            border-radius: 4px;
            box-shadow: 0 4px 16px rgba(19, 27, 46, .15);
        }

        /* Layar kecil: iframe penuh, tanpa bingkai */
        .preview-frame-wrap.is-fit iframe {
            position: static;
            width: 100%;
            height: 100%;
            transform: none;
            border-radius: 0;
            box-shadow: none;
        }

        .preview-frame-wrap.is-fit {
            background: #fff;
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

        #reloadPreview i.spin {
            display: inline-block;
            animation: reloadSpin .7s linear infinite;
        }

        @keyframes reloadSpin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <script>
        // const rawTemplate = @json($previewTemplate);
        // const rawTemplate = @json($rawPreviewTemplate);
        const previewFrame = document.getElementById('previewFrame');
        // ================= DEVICE MODE (mobile / desktop) =================
        const previewWrap = document.getElementById('previewWrap');
        const deviceBtns = document.querySelectorAll('[data-device]');

        const MOBILE_SIZE = {
            w: 375,
            h: 780
        };
        const DESKTOP_W = 1280;
        let deviceMode = 'mobile';

        function applyDeviceMode() {
            if (!previewWrap) return;
            previewWrap.dataset.device = deviceMode;

            const cw = previewWrap.clientWidth;
            const ch = previewWrap.clientHeight;
            if (!cw || !ch) return;

            const pad = deviceMode === 'mobile' ? 12 : 0;
            let vw, vh, scale;

            if (deviceMode === 'mobile') {
                vw = MOBILE_SIZE.w;
                vh = MOBILE_SIZE.h;
                scale = Math.min(1, (cw - pad * 2) / vw, (ch - pad * 2) / vh);
            } else {
                vw = DESKTOP_W;
                scale = Math.min(1, cw / vw);
                vh = ch / scale;
            }

            previewFrame.style.width = vw + 'px';
            previewFrame.style.height = vh + 'px';
            previewFrame.style.transform = `scale(${scale})`;
            previewFrame.style.left = ((cw - vw * scale) / 2) + 'px';
            previewFrame.style.top = ((ch - vh * scale) / 2) + 'px';
        }

        deviceBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                deviceMode = btn.dataset.device;
                deviceBtns.forEach(b => b.classList.toggle('active', b === btn));
                applyDeviceMode();
            });
        });

        new ResizeObserver(applyDeviceMode).observe(previewWrap);

        window.previewImages = @json($oldPreviewImages ?? []);
        window.derivedValues = {};

        const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];

        // hitung field turunan (tanggal_akad_display & hari_akad) dari 1 input datetime
        function deriveDateFields(isoValue) {
            if (!isoValue) return {};
            const d = new Date(isoValue);
            if (isNaN(d)) return {};
            return {
                tanggal_akad_display: `${d.getDate()} ${monthNames[d.getMonth()]} ${d.getFullYear()}`,
                hari_akad: dayNames[d.getDay()],
            };
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));
        }

        // Untuk field yang disisipkan ke dalam JS string literal di template
        // (misal cerita_items_json), bukan ke teks HTML biasa. HTML-escape akan
        // merusak tanda kutip JSON, jadi dipakai escaping khusus JS-string.
        function escapeJsString(str) {
            return String(str)
                .replace(/\\/g, '\\\\')
                .replace(/"/g, '\\"')
                .replace(/\r?\n/g, '\\n')
                .replace(/<\/script/gi, '<\\/script');
        }

        const JS_STRING_FIELDS = ['cerita_items_json'];

        // function renderPreview() {
        //     let html = rawTemplate;

        //     document.querySelectorAll('.preview-input').forEach(input => {
        //         const key = input.dataset.field;
        //         const val = input.value || '';

        //         if (key === 'tanggal_akad_iso') {
        //             window.derivedValues = deriveDateFields(val);
        //         }

        //         const re = new RegExp('\\{\\{\\s*' + key + '\\s*\\}\\}', 'g');
        //         const replacement = JS_STRING_FIELDS.includes(key) ? escapeJsString(val) : escapeHtml(val);
        //         html = html.replace(re, () => replacement);          // <-- diubah
        //     });

        //     Object.entries(window.derivedValues).forEach(([key, val]) => {
        //         const re = new RegExp('\\{\\{\\s*' + key + '\\s*\\}\\}', 'g');
        //         html = html.replace(re, () => escapeHtml(val));      // <-- diubah
        //     });

        //     Object.entries(window.previewImages).forEach(([key, url]) => {
        //         const re = new RegExp('\\{\\{\\s*' + key + '\\s*\\}\\}', 'g');
        //         html = html.replace(re, () => url);                  // <-- diubah
        //     });

        //     previewFrame.srcdoc = html;
        // }
        const previewUrl = @json(route('PesananCustPreviewRender', encrypt($product->id)));
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? @json(csrf_token());
        let previewAbort = null;

        async function renderPreview() {
            const fd = new FormData();

            document.querySelectorAll('.preview-input').forEach(input => {
                fd.append(input.dataset.field, input.value || '');
            });

            // foto: kirim dataURL dari window.previewImages
            Object.entries(window.previewImages).forEach(([key, url]) => {
                if (url && String(url).startsWith('data:image/')) fd.append(key, url);
            });

            previewAbort?.abort();
            previewAbort = new AbortController();

            try {
                const res = await fetch(previewUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf
                    },
                    body: fd,
                    signal: previewAbort.signal,
                });
                if (res.ok) previewFrame.srcdoc = await res.text();
            } catch (e) {
                if (e.name !== 'AbortError') console.error(e);
            }
        }

        // let renderTimer;
        // const debouncedRender = () => {
        //     clearTimeout(renderTimer);
        //     renderTimer = setTimeout(renderPreview, 150);
        // };



        let previewDirty = true;

        function isPreviewVisible() {
            const row = document.getElementById('customizeRow');
            // Desktop: selalu terlihat. Mobile: hanya di tab "preview".
            return window.innerWidth >= 768 || row?.dataset.mobileTab === 'preview';
        }

        let renderTimer;
        const debouncedRender = () => {
            clearTimeout(renderTimer);
            renderTimer = setTimeout(() => {
                if (isPreviewVisible()) {
                    renderPreview();
                    previewDirty = false;
                } else {
                    previewDirty = true; // tunda sampai tab dibuka
                }
            }, 400);
        };

                // ================= TOMBOL REFRESH PRATINJAU =================
        const reloadBtn = document.getElementById('reloadPreview');

        reloadBtn?.addEventListener('click', async () => {
            const icon = reloadBtn.querySelector('i');

            reloadBtn.disabled = true;   // cegah klik beruntun (route dibatasi throttle preview-render)
            icon.classList.add('spin');

            clearTimeout(renderTimer);   // batalkan render tertunda dari debounce
            await renderPreview();       // ambil ulang dari server dengan data form terkini
            previewDirty = false;
            applyDeviceMode();           // sesuaikan ulang ukuran/skala iframe

            // jeda singkat supaya animasi terlihat dan tidak mudah di-spam
            setTimeout(() => {
                reloadBtn.disabled = false;
                icon.classList.remove('spin');
            }, 600);
        });

        document.querySelectorAll('.preview-input').forEach(input => {
            input.addEventListener('input', debouncedRender);
        });

        function getPhotoEls(field) {
            return {
                wrap: document.querySelector(`.preview-thumb-wrap[data-field="${field}"]`),
                flag: document.querySelector(`.preview-remove-flag[data-field="${field}"]`),
                input: document.querySelector(`.preview-file[data-field="${field}"]`),
            };
        }

        document.querySelectorAll('.preview-file').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;

                const field = this.dataset.field;
                const {
                    wrap,
                    flag
                } = getPhotoEls(field);

                const reader = new FileReader();
                reader.onload = function(e) {
                    const dataUrl = e.target.result; // data:image/jpeg;base64,...

                    window.previewImages[field] = dataUrl;
                    flag.value = '0'; // upload baru membatalkan permintaan hapus
                    wrap.querySelector('img').src = dataUrl;
                    wrap.classList.remove('d-none');

                    debouncedRender(); // sebelumnya renderPreview();
                };
                reader.readAsDataURL(file);
            });
        });

        document.querySelectorAll('.preview-remove-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const field = this.dataset.field;
                const {
                    wrap,
                    flag,
                    input
                } = getPhotoEls(field);

                input.value = ''; // kosongkan file yang dipilih
                flag.value = '1'; // minta server hapus foto lama
                window.previewImages[field] = ''; // placeholder jadi kosong di preview
                wrap.classList.add('d-none');

                debouncedRender(); // sebelumnya renderPreview();
            });
        });

        renderPreview();
        applyDeviceMode();

        // ================= REPEATER: KISAH KAMI =================
        const ceritaRepeaterEl = document.getElementById('ceritaRepeater');
        const ceritaItemsInput = document.getElementById('ceritaItemsInput');
        const addCeritaBtn = document.getElementById('addCeritaBtn');

        // Hanya jalan kalau field cerita_items_json memang ada di template ini
        if (ceritaRepeaterEl && ceritaItemsInput && addCeritaBtn) {
            let ceritaItems = [];

            // seed dari data tersimpan (cerita_items_json disimpan sebagai string JSON)
            try {
                const seed = JSON.parse(@json($oldData['cerita_items_json'] ?? '[]') || '[]');
                if (Array.isArray(seed)) ceritaItems = seed;
            } catch (e) {
                ceritaItems = [];
            }

            function syncCeritaInput() {
                ceritaItemsInput.value = JSON.stringify(ceritaItems);
                debouncedRender(); // sebelumnya renderPreview();
            }

            function renderCeritaRows() {
                if (ceritaItems.length === 0) {
                    ceritaRepeaterEl.innerHTML = '<p class="cerita-empty-hint">Belum ada cerita ditambahkan.</p>';
                    return;
                }

                ceritaRepeaterEl.innerHTML = ceritaItems.map((item, idx) => `
        <div class="cerita-row" data-index="${idx}">
            <button type="button" class="cerita-remove" data-remove="${idx}">
                <i class="bi bi-x"></i>
            </button>
            <label>Tahun</label>
            <input type="text" data-key="tahun" data-index="${idx}" value="${escapeHtml(item.tahun || '')}" placeholder="cth. 2021">
            <label>Judul</label>
            <input type="text" data-key="judul" data-index="${idx}" value="${escapeHtml(item.judul || '')}" placeholder="cth. Pertama Kali Bertemu">
            <label>Deskripsi</label>
            <textarea data-key="deskripsi" data-index="${idx}" placeholder="Ceritakan momennya...">${escapeHtml(item.deskripsi || '')}</textarea>
        </div>
    `).join('');

                // input & textarea berubah -> update data
                ceritaRepeaterEl.querySelectorAll('input[data-key], textarea[data-key]').forEach(el => {
                    el.addEventListener('input', function() {
                        const idx = parseInt(this.dataset.index, 10);
                        const key = this.dataset.key;
                        ceritaItems[idx][key] = this.value;
                        syncCeritaInput();
                    });
                });

                // tombol hapus
                ceritaRepeaterEl.querySelectorAll('[data-remove]').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const idx = parseInt(this.dataset.remove, 10);
                        ceritaItems.splice(idx, 1);
                        renderCeritaRows();
                        syncCeritaInput();
                    });
                });
            }

            addCeritaBtn.addEventListener('click', function() {
                ceritaItems.push({
                    tahun: '',
                    judul: '',
                    deskripsi: ''
                });
                renderCeritaRows();
                syncCeritaInput();
            });

            renderCeritaRows();
            syncCeritaInput();
        }

        // ================= STEPPER LOGIC =================
        const formSteps = Array.from(document.querySelectorAll('.form-step'));
        const stepperItems = Array.from(document.querySelectorAll('.step-item'));
        let currentStep = 0;

        function updateStepperUI() {
            stepperItems.forEach((item, idx) => {
                item.classList.remove('active', 'completed');
                if (idx < currentStep) item.classList.add('completed');
                else if (idx === currentStep) item.classList.add('active');
            });
        }

        function showStep(index) {
            formSteps.forEach((step, idx) => {
                step.classList.toggle('d-none', idx !== index);
            });
            currentStep = index;
            updateStepperUI();
        }

        function validateStep(stepEl) {
            const inputs = stepEl.querySelectorAll('input[required], textarea[required], select[required]');
            for (const input of inputs) {
                if (!input.reportValidity()) return false;
            }
            return true;
        }

        document.querySelectorAll('.step-next').forEach(btn => {
            btn.addEventListener('click', function() {
                const stepEl = this.closest('.form-step');
                if (!validateStep(stepEl)) return;
                const next = parseInt(stepEl.dataset.stepIndex, 10) + 1;
                if (next < formSteps.length) showStep(next);
            });
        });

        document.querySelectorAll('.step-prev').forEach(btn => {
            btn.addEventListener('click', function() {
                const stepEl = this.closest('.form-step');
                const prev = parseInt(stepEl.dataset.stepIndex, 10) - 1;
                if (prev >= 0) showStep(prev);
            });
        });

        // klik langsung di stepper header (hanya boleh mundur atau ke step yang sudah dilewati)
        stepperItems.forEach((item, idx) => {
            item.style.cursor = 'pointer';
            item.addEventListener('click', () => {
                if (idx <= currentStep) showStep(idx);
            });
        });

        updateStepperUI();

        // ================= TAB MOBILE: FORM <-> PRATINJAU =================
        (function() {
            const row = document.getElementById('customizeRow');
            const btns = document.querySelectorAll('[data-mobile-tab-btn]');
            if (!row || btns.length === 0) return;

            function setMobileTab(tab) {
                row.dataset.mobileTab = tab;

                btns.forEach(b => b.classList.toggle('active', b.dataset.mobileTabBtn === tab));

                if (tab === 'preview' && previewDirty) {
                    renderPreview();
                    previewDirty = false;
                }

                applyDeviceMode(); // <-- tambahkan

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            btns.forEach(b => b.addEventListener('click', () => setMobileTab(b.dataset.mobileTabBtn)));

            // Kalau layar diperbesar ke desktop, pastikan dua panel tampil lagi
            window.addEventListener('resize', function() {
                if (window.innerWidth < 768) return;

                if (row.dataset.mobileTab !== 'form') {
                    row.dataset.mobileTab = 'form';
                    btns.forEach(b => b.classList.toggle('active', b.dataset.mobileTabBtn === 'form'));
                }

                if (previewDirty) {
                    renderPreview();
                    previewDirty = false;
                }
            });

            // Pindah step form di mobile: scroll ke atas supaya field pertama kelihatan
            document.querySelectorAll('.step-next, .step-prev').forEach(btn => {
                btn.addEventListener('click', () => {
                    if (window.innerWidth < 768) window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            });
        })();
    </script>
@endsection
