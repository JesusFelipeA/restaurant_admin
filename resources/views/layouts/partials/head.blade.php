    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1A1310">
    <title>@yield('title', 'Panel') · Barbacoa 039</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui'],
                    },
                    colors: {
                        primary: '#B23B1E',
                        primaryDark: '#8A2C16',
                        primaryLight: '#F3D9CC',
                        secondary: '#2F5D50',
                        accent: '#E39B2D',
                        surface: '#FAF6F1',
                        surfaceAlt: '#F3EBE2',
                        line: '#E8DDD1',
                        ink: '#231A16',
                        muted: '#6E6058',
                        charcoal: '#1A1310',
                        success: '#2F7D4F',
                        info: '#3B6B8C',
                        danger: '#B23A2E',
                        warning: '#C97A1A',
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(35,26,22,0.04), 0 8px 24px -12px rgba(35,26,22,0.12)',
                        card: '0 1px 3px rgba(35,26,22,0.06), 0 16px 36px -16px rgba(178,59,30,0.22)',
                    },
                },
            },
        };
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .card { @apply bg-white rounded-2xl border border-line shadow-soft; }
            .card-title { @apply font-bold text-ink; }

            .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 min-h-[44px] text-sm font-semibold transition active:scale-[0.98] focus:outline-none focus-visible:ring-4 disabled:opacity-50; }
            .btn-primary { @apply bg-primary text-white shadow-soft hover:bg-primaryDark focus-visible:ring-primary/25; }
            .btn-secondary { @apply bg-white text-ink border border-line hover:bg-surfaceAlt focus-visible:ring-primary/15; }
            .btn-success { @apply bg-secondary text-white shadow-soft hover:bg-[#244A40] focus-visible:ring-secondary/25; }
            .btn-danger { @apply bg-danger text-white shadow-soft hover:bg-[#932E24] focus-visible:ring-danger/25; }

            .label { @apply block text-sm font-semibold text-ink mb-1.5; }
            .input { @apply w-full rounded-xl border border-line bg-white px-3.5 py-2.5 min-h-[44px] text-sm text-ink placeholder:text-muted/60 transition focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/15; }

            .table-head { @apply bg-surfaceAlt/70 text-left text-[11px] uppercase tracking-wider text-muted; }
            .table-head th { @apply px-5 py-3 font-semibold; }
            .table-body { @apply divide-y divide-surfaceAlt; }
            .table-body td { @apply px-5 py-3.5; }

            .link-action { @apply inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-sm font-semibold transition; }
        }
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #E4D8CB; border-radius: 999px; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="32x32" href="/icons/favicon-32.png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Barbacoa 039">
    <meta name="application-name" content="Barbacoa 039">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }
    </script>
