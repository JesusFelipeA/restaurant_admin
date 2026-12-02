<!DOCTYPE html>
<html lang="es">
<head>
    @include('layouts.partials.head')
    <style>
        html, body { overscroll-behavior-y: none; -webkit-tap-highlight-color: transparent; }
    </style>
</head>
<body class="font-sans bg-surface text-ink min-h-screen antialiased">
@php $usuarioActual = auth()->user(); @endphp

<header class="sticky top-0 z-40 bg-charcoal text-white pt-[env(safe-area-inset-top)]">
    <div class="max-w-6xl mx-auto flex items-center gap-3 px-4 h-16">
        @hasSection('back')
            <a href="@yield('back')" class="w-10 h-10 -ml-1 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center shrink-0" aria-label="Regresar">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            </a>
        @else
            <x-brand-mark class="w-10 h-10" />
        @endif

        <div class="min-w-0 flex-1 leading-tight">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-accent truncate">
                Barbacoa 039
                @if ($usuarioActual->sucursal)
                    · {{ $usuarioActual->sucursal->nombre }}
                @endif
            </p>
            <p class="font-extrabold truncate">@yield('title', 'Mesas')</p>
        </div>

        <button type="button" id="botonInstalar"
                class="hidden h-10 px-3 rounded-xl bg-accent text-charcoal text-xs font-extrabold items-center gap-1.5">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12m0 0-4-4m4 4 4-4M5 21h14"/></svg>
            Instalar
        </button>

        <div class="relative">
            <button type="button" onclick="document.getElementById('menuUsuario').classList.toggle('hidden')"
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-primary font-extrabold flex items-center justify-center" aria-label="Menú de usuario">
                {{ strtoupper(mb_substr($usuarioActual->nombre, 0, 1)) }}
            </button>
            <div id="menuUsuario" class="hidden absolute right-0 mt-2 w-60 rounded-2xl bg-white text-ink shadow-card border border-line overflow-hidden">
                <div class="px-4 py-3 border-b border-line">
                    <p class="font-bold truncate">{{ $usuarioActual->nombre }}</p>
                    <p class="text-xs text-muted uppercase tracking-wide">{{ $usuarioActual->rol->nombre ?? '' }}</p>
                </div>
                @if ($usuarioActual->esAdministrador())
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm font-semibold hover:bg-surfaceAlt">
                        <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z"/></svg>
                        Ir al panel administrativo
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-3 text-sm font-semibold text-danger hover:bg-danger/5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 pt-4 @yield('main-class', 'pb-[max(1.5rem,env(safe-area-inset-bottom))]')">
    @if (session('status'))
        <div data-aviso class="mb-4 flex items-center gap-3 rounded-2xl border border-success/20 bg-success/10 text-success px-4 py-3 text-sm font-semibold">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 flex gap-3 rounded-2xl border border-danger/20 bg-danger/10 text-danger px-4 py-3 text-sm font-semibold">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 8v5m0 3h.01"/></svg>
            <ul class="space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script>
    // Cierra el menú de usuario al tocar fuera
    document.addEventListener('click', function (event) {
        const menu = document.getElementById('menuUsuario');
        if (menu && !menu.classList.contains('hidden') && !event.target.closest('#menuUsuario') && !event.target.closest('[aria-label="Menú de usuario"]')) {
            menu.classList.add('hidden');
        }
    });

    // Botón "Instalar" de la PWA (Chrome / Edge / Android)
    let eventoInstalacion = null;
    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        eventoInstalacion = event;
        document.getElementById('botonInstalar').classList.replace('hidden', 'flex');
    });
    document.getElementById('botonInstalar').addEventListener('click', async function () {
        if (!eventoInstalacion) return;
        eventoInstalacion.prompt();
        await eventoInstalacion.userChoice;
        eventoInstalacion = null;
        this.classList.replace('flex', 'hidden');
    });

    // Evita doble envío de formularios (doble toque en el celular)
    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (event.defaultPrevented) return;
        if (form.dataset.enviado) {
            event.preventDefault();
            return;
        }
        form.dataset.enviado = '1';
        form.querySelectorAll('button[type="submit"]').forEach(function (boton) {
            boton.classList.add('opacity-60', 'pointer-events-none');
        });
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-enviado]').forEach(function (form) {
            delete form.dataset.enviado;
            form.querySelectorAll('button[type="submit"]').forEach(function (boton) {
                boton.classList.remove('opacity-60', 'pointer-events-none');
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
