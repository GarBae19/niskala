@extends('layouts.admin.admin')

@push('styles')
    <style>
        .pv-stage {
            position: relative;
            overflow: hidden;
            height: 78vh;
            min-height: 560px;
            background: #eef0f4;
            border-radius: 0 0 10px 10px;
        }

        .pv-stage iframe {
            position: absolute;
            top: 0;
            left: 0;
            border: 0;
            background: #fff;
            transform-origin: top left;
        }

        .pv-stage[data-device="mobile"] iframe {
            border-radius: 22px;
            box-shadow: 0 0 0 8px #1b2233, 0 12px 32px rgba(19, 27, 46, .25);
        }

        .pv-stage[data-device="desktop"] iframe {
            border-radius: 4px;
            box-shadow: 0 4px 16px rgba(19, 27, 46, .15);
        }
    </style>
@endpush

@section('content')
    <a href="{{ route('admin.products.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i>
        Kembali</a>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 my-2">
        <div>
            <h4 class="mb-0">Preview: {{ $product->name }}</h4>
            <div class="small text-muted">Ditampilkan dengan data contoh, bukan data pelanggan.</div>
        </div>
        <div class="d-flex gap-2">
            <div class="btn-group btn-group-sm" id="deviceToggle">
                <button type="button" class="btn btn-outline-secondary" data-device="desktop"><i class="bi bi-display"></i>
                    Desktop</button>
                <button type="button" class="btn btn-secondary active" data-device="mobile"><i class="bi bi-phone"></i>
                    Mobile</button>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="reloadPv"><i
                    class="bi bi-arrow-clockwise"></i></button>
            <a href="{{ route('admin.products.render', $product) }}" target="_blank"
                class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right"></i></a>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary"><i
                    class="bi bi-pencil"></i> Edit</a>
        </div>
    </div>

    <div class="card">
        <div class="pv-stage" id="pvStage" data-device="mobile">
            <iframe id="pvFrame" src="{{ route('admin.products.render', $product) }}" sandbox="allow-scripts"
                title="Preview template"></iframe>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const stage = document.getElementById('pvStage');
            const frame = document.getElementById('pvFrame');
            const btns = document.querySelectorAll('#deviceToggle [data-device]');
            const src = frame.getAttribute('src');
            let mode = 'mobile';

            function apply() {
                stage.dataset.device = mode;
                const cw = stage.clientWidth,
                    ch = stage.clientHeight;
                if (!cw || !ch) return;
                let vw, vh, scale;
                if (mode === 'mobile') {
                    vw = 375;
                    vh = 780;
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

            document.getElementById('reloadPv').addEventListener('click', () => {
                frame.src = src;
            });
            new ResizeObserver(apply).observe(stage);
            apply();
        })();
    </script>
@endpush
