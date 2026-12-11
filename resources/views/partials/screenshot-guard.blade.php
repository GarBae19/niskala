<style>
    @media print {

        html,
        body {
            display: none !important;
        }
    }

    .sg-protected img {
        -webkit-user-drag: none;
        user-select: none;
        -webkit-touch-callout: none;
    }

    html.sg-hidden body {
        filter: blur(40px);
    }
</style>

<script>
    (function() {
        const root = document.documentElement;
        document.body.classList.add('sg-protected');

        const hide = (ms) => {
            root.classList.add('sg-hidden');
            if (ms) setTimeout(() => root.classList.remove('sg-hidden'), ms);
        };
        const clearClipboard = () => navigator.clipboard?.writeText(' ').catch(() => {});

        // Tab disembunyikan / pindah aplikasi
        document.addEventListener('visibilitychange', () => {
            root.classList.toggle('sg-hidden', document.hidden);
        });

        // Fokus pindah ke luar halaman (mis. overlay Snipping Tool), kecuali klik di iframe pratinjau
        window.addEventListener('blur', () => {
            setTimeout(() => {
                if (document.activeElement?.tagName !== 'IFRAME') hide();
            }, 0);
        });
        window.addEventListener('focus', () => root.classList.remove('sg-hidden'));

        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('dragstart', e => {
            if (e.target.tagName === 'IMG') e.preventDefault();
        });

        document.addEventListener('keyup', e => {
            if (e.key === 'PrintScreen') clearClipboard();
        });
        document.addEventListener('keydown', e => {
            const k = e.key.toLowerCase();
            const blocked =
                e.key === 'PrintScreen' ||
                ((e.ctrlKey || e.metaKey) && ['p', 's'].includes(k)) ||
                (e.metaKey && e.shiftKey && ['3', '4', '5'].includes(k)) ||
                (e.shiftKey && e.metaKey && k === 's'); // Win+Shift+S
            if (blocked) {
                e.preventDefault();
                hide(1500);
                clearClipboard();
            }
        });
    })();
</script>
