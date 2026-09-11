<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel') · Barbacoa Admin</title>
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
                        primary: '#B5472B',
                        primaryDark: '#8C3A22',
                        primaryLight: '#E8C9B8',
                        secondary: '#2F5D50',
                        accent: '#E8A33D',
                        surfaceAlt: '#F3EBE2',
                        ink: '#2B221D',
                        muted: '#6B5D53',
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(43,34,29,0.04), 0 8px 24px -12px rgba(43,34,29,0.10)',
                        card: '0 1px 3px rgba(43,34,29,0.06), 0 12px 32px -16px rgba(181,71,43,0.18)',
                    },
                },
            },
        };
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #E4D8CB; border-radius: 999px; }
    </style>
</head>
<body class="font-sans bg-[#FBF7F2] text-ink min-h-screen antialiased">

@auth
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-64 shrink-0 bg-gradient-to-b from-primary to-primaryDark text-white flex flex-col">
        <div class="px-6 py-7 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center text-xl">🍖</div>
            <div>
                <p class="font-extrabold leading-tight">Barbacoa</p>
                <p class="text-primaryLight text-xs">Panel administrativo</p>
            </div>
        </div>

        <nav class="flex-1 px-3 space-y-1 mt-2">
            @php
                $links = [
                    ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
                    ['route' => 'ventas.index', 'label' => 'Ventas', 'icon' => 'chart'],
                    ['route' => 'mesas.index', 'label' => 'Mesas', 'icon' => 'table'],
                    ['route' => 'categorias.index', 'label' => 'Categorías', 'icon' => 'tag'],
                    ['route' => 'productos.index', 'label' => 'Productos', 'icon' => 'box'],
                    ['route' => 'usuarios.index', 'label' => 'Usuarios', 'icon' => 'users'],
                ];
                $icons = [
                    'grid' => 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z',
                    'chart' => 'M4 20V10m6 10V4m6 16v-7',
                    'table' => 'M3 5h18M3 12h18M3 19h18M8 5v14',
                    'tag' => 'M4 4h7l9 9-7 7-9-9V4Zm4 4h.01',
                    'box' => 'M3 7l9-4 9 4-9 4-9-4Zm0 0v10l9 4 9-4V7M12 11v10',
                    'users' => 'M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM2 20c0-3 3-5 6-5s6 2 6 5m2-5c3 0 6 2 6 5',
                ];
            @endphp
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition
                          {{ request()->routeIs($link['route'] . '*') ? 'bg-white text-primaryDark shadow-soft' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4.5 h-4.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $icons[$link['icon']] }}" />
                    </svg>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="px-4 py-4 mx-3 mb-4 rounded-xl bg-white/10">
            <p class="text-sm font-semibold truncate">{{ auth()->user()->nombre }}</p>
            <p class="text-xs text-primaryLight truncate mb-2">{{ auth()->user()->rol->nombre ?? '' }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-white/90 hover:text-white flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-10 bg-[#FBF7F2]/90 backdrop-blur border-b border-[#E4D8CB] px-8 py-5">
            <div class="flex items-center justify-between">
                <h1 class="text-xl font-extrabold text-ink">@yield('title', 'Panel')</h1>
                <p class="text-sm text-muted">{{ now()->translatedFormat('l d \d\e F, Y') }}</p>
            </div>
        </header>

        <main class="flex-1 p-8">
            @if (session('status'))
                <div class="mb-5 flex items-center gap-2 rounded-xl bg-[#2F7D4F]/10 text-[#2F7D4F] px-4 py-3 text-sm font-medium">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-[#B23A2E]/10 text-[#B23A2E] px-4 py-3 text-sm font-medium">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@else
    @yield('content')
@endauth

</body>
</html>
