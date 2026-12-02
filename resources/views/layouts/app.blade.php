<!DOCTYPE html>
<html lang="es">
<head>
    @include('layouts.partials.head')
</head>
<body class="font-sans bg-surface text-ink min-h-screen antialiased">

@auth
@php
    $sucursalActiva = app(\App\Services\SucursalActiva::class);
    $sucursalActual = $sucursalActiva->sucursal();
    $cuentasPendientes = \App\Models\Orden::deSucursal($sucursalActual?->id)->where('estado', 'CUENTA_SOLICITADA')->count();
    $links = [
        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ['route' => 'cobros.index', 'label' => 'Cuentas por cobrar', 'icon' => 'cash', 'badge' => $cuentasPendientes],
        ['route' => 'ventas.index', 'label' => 'Ventas', 'icon' => 'chart'],
        ['route' => 'cortes.index', 'label' => 'Cortes de caja', 'icon' => 'receipt'],
        ['route' => 'mesas.index', 'label' => 'Mesas', 'icon' => 'table'],
        ['route' => 'categorias.index', 'label' => 'Categorías', 'icon' => 'tag'],
        ['route' => 'productos.index', 'label' => 'Productos', 'icon' => 'box'],
        ['route' => 'usuarios.index', 'label' => 'Usuarios', 'icon' => 'users'],
    ];
    if ($sucursalActiva->puedeCambiar()) {
        $links[] = ['route' => 'sucursales.index', 'label' => 'Sucursales', 'icon' => 'store'];
    }
    $icons = [
        'grid' => 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z',
        'chart' => 'M4 20V10m6 10V4m6 16v-7',
        'cash' => 'M3 8h18v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8Zm0 0 2-4h14l2 4M12 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z',
        'receipt' => 'M6 2h12a1 1 0 0 1 1 1v19l-3-2-2 2-2-2-2 2-2-2-3 2V3a1 1 0 0 1 1-1Zm3 6h6m-6 4h6m-6 4h3',
        'table' => 'M3 5h18M3 12h18M3 19h18M8 5v14',
        'tag' => 'M4 4h7l9 9-7 7-9-9V4Zm4 4h.01',
        'box' => 'M3 7l9-4 9 4-9 4-9-4Zm0 0v10l9 4 9-4V7M12 11v10',
        'users' => 'M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 0a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM2 20c0-3 3-5 6-5s6 2 6 5m2-5c3 0 6 2 6 5',
        'store' => 'M3 9 4.5 4h15L21 9M3 9v11h18V9M3 9h18M9 20v-6h6v6',
    ];
    $usuarioActual = auth()->user();
@endphp

<div class="lg:flex min-h-screen">
    {{-- Fondo oscuro del menú en móvil --}}
    <div id="sidebarOverlay" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity lg:hidden"
         onclick="toggleSidebar(false)"></div>

    {{-- Sidebar --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full transition-transform duration-300 ease-out
                  lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:w-64 shrink-0
                  bg-charcoal text-white flex flex-col overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-primary/30 blur-3xl"></div>

        <div class="relative px-5 pt-6 pb-5 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-brand-mark class="w-11 h-11" />
                <div class="leading-tight">
                    <p class="font-extrabold tracking-tight text-[17px]">Barbacoa <span class="text-accent">039</span></p>
                    <p class="text-white/50 text-[11px] uppercase tracking-[0.18em]">Punto de venta</p>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center" aria-label="Cerrar menú">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        {{-- Sucursal con la que se trabaja --}}
        <div class="relative mx-3 mb-3">
            @if ($sucursalActiva->puedeCambiar())
                <form method="POST" action="{{ route('sucursal-activa.update') }}">
                    @csrf
                    <label for="selectorSucursal" class="block px-3 mb-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-white/35">Sucursal</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['store'] }}"/></svg>
                        <select id="selectorSucursal" name="sucursal_id" onchange="this.form.submit()"
                                class="w-full appearance-none rounded-xl bg-white/[0.08] border border-white/10 pl-9 pr-9 py-2.5 min-h-[44px] text-sm font-semibold text-white focus:outline-none focus:ring-4 focus:ring-accent/25 cursor-pointer">
                            <option value="" class="text-ink">Todas las sucursales</option>
                            @foreach (\App\Models\Sucursal::orderBy('nombre')->get() as $opcionSucursal)
                                <option value="{{ $opcionSucursal->id }}" class="text-ink" @selected($sucursalActual?->id === $opcionSucursal->id)>
                                    {{ $opcionSucursal->nombre }}{{ $opcionSucursal->activa ? '' : ' (inactiva)' }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                    <noscript><button type="submit" class="mt-2 btn btn-secondary w-full">Cambiar</button></noscript>
                </form>
            @elseif ($sucursalActual)
                <div class="flex items-center gap-2.5 rounded-xl bg-white/[0.06] border border-white/10 px-3 py-2.5">
                    <svg class="w-4 h-4 text-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['store'] }}"/></svg>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/35 leading-none mb-1">Sucursal</p>
                        <p class="text-sm font-semibold truncate">{{ $sucursalActual->nombre }}</p>
                    </div>
                </div>
            @endif
        </div>

        <p class="relative px-6 mt-2 mb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-white/35">Menú</p>
        <nav class="relative flex-1 px-3 space-y-1 overflow-y-auto no-scrollbar">
            @foreach ($links as $link)
                @php $activo = request()->routeIs($link['route']) || request()->routeIs(\Illuminate\Support\Str::before($link['route'], '.') . '.*'); @endphp
                <a href="{{ route($link['route']) }}"
                   class="relative flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-semibold transition
                          {{ $activo ? 'bg-primary text-white shadow-[0_8px_20px_-8px_rgba(178,59,30,0.8)]' : 'text-white/70 hover:bg-white/[0.07] hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $icons[$link['icon']] }}" />
                    </svg>
                    {{ $link['label'] }}
                    @if (! empty($link['badge']))
                        <span class="ml-auto min-w-[1.5rem] h-6 px-1.5 rounded-full text-xs font-extrabold flex items-center justify-center tabular
                                     {{ $activo ? 'bg-white text-primary' : 'bg-primary text-white animate-pulse' }}">{{ $link['badge'] }}</span>
                    @elseif ($activo)
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-accent"></span>
                    @endif
                </a>
            @endforeach

            <p class="px-3 pt-5 pb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-white/35">Servicio</p>
            <a href="{{ route('meseros.mesas') }}"
               class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-semibold text-white/70 hover:bg-white/[0.07] hover:text-white transition">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm4 17h2"/></svg>
                Vista de meseros
                <svg class="ml-auto w-4 h-4 opacity-60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </a>
        </nav>

        <div class="relative m-3 p-3 rounded-2xl bg-white/[0.06] border border-white/10">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-primary text-white font-extrabold flex items-center justify-center shrink-0">
                    {{ strtoupper(mb_substr($usuarioActual->nombre, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $usuarioActual->nombre }}</p>
                    <p class="text-[11px] text-white/50 truncate uppercase tracking-wide">{{ $usuarioActual->rol->nombre ?? '' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl py-2.5 text-xs font-semibold text-white/80 bg-white/[0.06] hover:bg-white/[0.12] hover:text-white transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 bg-surface/85 backdrop-blur-md border-b border-line">
            <div class="flex items-center gap-3 px-4 sm:px-6 lg:px-8 py-3.5 lg:py-4">
                <button type="button" onclick="toggleSidebar(true)" class="relative lg:hidden w-11 h-11 -ml-1 rounded-xl bg-white border border-line flex items-center justify-center text-ink shadow-soft" aria-label="Abrir menú">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                    @if ($cuentasPendientes > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[1.25rem] h-5 px-1 rounded-full bg-primary text-white text-[11px] font-extrabold flex items-center justify-center">{{ $cuentasPendientes }}</span>
                    @endif
                </button>

                <div class="min-w-0 flex-1">
                    <p class="lg:hidden text-[11px] font-bold uppercase tracking-[0.16em] text-primary leading-none mb-1 truncate">
                        Barbacoa 039 · {{ $sucursalActual?->nombre ?? 'Todas las sucursales' }}
                    </p>
                    <h1 class="text-lg sm:text-xl font-extrabold text-ink truncate">@yield('title', 'Panel')</h1>
                </div>

                <div class="hidden sm:flex items-center gap-2 rounded-xl bg-white border border-line px-3.5 py-2 shadow-soft">
                    <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>
                    <span class="text-sm font-medium text-muted first-letter:uppercase">{{ now()->translatedFormat('l d \d\e F, Y') }}</span>
                    <span class="w-px h-4 bg-line mx-1"></span>
                    <span id="relojPos" class="text-sm font-bold text-ink tabular">{{ now()->format('H:i') }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 sm:px-6 lg:px-8 py-5 sm:py-7 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
            @if (session('status'))
                <div class="mb-5 flex items-center gap-3 rounded-2xl border border-success/20 bg-success/10 text-success px-4 py-3 text-sm font-semibold">
                    <span class="w-7 h-7 rounded-lg bg-success/15 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    </span>
                    <span class="flex-1">{{ session('status') }}</span>
                    @if (session('ticket_orden'))
                        <button type="button" onclick="imprimirTicket('{{ route('tickets.orden', session('ticket_orden')) }}')"
                                class="shrink-0 inline-flex items-center gap-1.5 rounded-xl bg-success text-white px-3 py-2 text-xs font-bold hover:opacity-90">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                            Imprimir ticket
                        </button>
                    @endif
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 flex gap-3 rounded-2xl border border-danger/20 bg-danger/10 text-danger px-4 py-3 text-sm font-medium">
                    <span class="w-7 h-7 rounded-lg bg-danger/15 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5m0 3h.01"/></svg>
                    </span>
                    <ul class="space-y-0.5 pt-1">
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

<script>
    /**
     * Imprime un ticket térmico sin salir de la página: lo carga en un iframe oculto
     * que lanza el diálogo de impresión y se elimina al terminar.
     */
    function imprimirTicket(url) {
        document.getElementById('marcoTicket')?.remove();
        const marco = document.createElement('iframe');
        marco.id = 'marcoTicket';
        marco.title = 'Ticket';
        marco.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
        marco.src = url + (url.includes('?') ? '&' : '?') + 'imprimir=1';
        document.body.appendChild(marco);
    }

    @if (session('ticket_orden'))
        if (localStorage.getItem('imprimirAlCobrar') !== 'no') {
            window.addEventListener('load', function () {
                imprimirTicket('{{ route('tickets.orden', session('ticket_orden')) }}');
            });
        }
    @endif

    function toggleSidebar(abrir) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('-translate-x-full', !abrir);
        overlay.classList.toggle('opacity-0', !abrir);
        overlay.classList.toggle('pointer-events-none', !abrir);
        document.body.classList.toggle('overflow-hidden', abrir);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            toggleSidebar(false);
        }
    });

    (function actualizarReloj() {
        const reloj = document.getElementById('relojPos');
        if (reloj) {
            const ahora = new Date();
            reloj.textContent = String(ahora.getHours()).padStart(2, '0') + ':' + String(ahora.getMinutes()).padStart(2, '0');
        }
        setTimeout(actualizarReloj, 15000);
    })();
</script>
@else
    @yield('content')
@endauth

</body>
</html>
