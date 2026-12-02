@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="min-h-screen bg-surface flex">

    {{-- =========================================================
        PANEL IZQUIERDO (marca)
    ========================================================== --}}
    <div class="hidden lg:flex lg:w-[52%] relative overflow-hidden bg-charcoal">
        <div class="absolute -top-40 -left-32 w-[520px] h-[520px] rounded-full bg-primary/35 blur-3xl"></div>
        <div class="absolute -bottom-48 -right-32 w-[560px] h-[560px] rounded-full bg-accent/15 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.05]" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 22px 22px;"></div>

        <div class="relative z-10 flex flex-col justify-between w-full p-12 xl:p-14">
            <div class="flex items-center gap-4">
                <x-brand-mark class="w-14 h-14" />
                <div>
                    <p class="text-white text-xl font-extrabold tracking-tight">Barbacoa <span class="text-accent">039</span></p>
                    <p class="text-white/45 text-[11px] uppercase tracking-[0.22em]">Punto de venta</p>
                </div>
            </div>

            <div class="max-w-xl">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/10 text-white/70 text-xs font-semibold mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                    Sistema de despacho y administración
                </div>

                <h2 class="text-5xl xl:text-6xl font-black text-white tracking-tight leading-[1.02]">
                    El sabor de siempre,
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-accent to-[#F0703F]">bajo control.</span>
                </h2>

                <p class="mt-6 text-white/60 text-base leading-7 max-w-lg">
                    Administra mesas, productos, ventas y cortes de caja desde una sola
                    plataforma, sincronizada con la aplicación de tus meseros.
                </p>

                <div class="grid grid-cols-3 gap-3 mt-10 max-w-lg">
                    @foreach ([
                        ['Mesas', 'M3 5h18M3 12h18M3 19h18M8 5v14'],
                        ['Ventas', 'M4 20V10m6 10V4m6 16v-7'],
                        ['Cortes', 'M9 12l2 2 4-4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
                    ] as [$texto, $icono])
                        <div class="rounded-2xl bg-white/[0.06] border border-white/10 p-4">
                            <span class="w-9 h-9 rounded-xl bg-white/10 text-accent flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icono }}"/></svg>
                            </span>
                            <p class="text-white font-bold text-sm mt-3">{{ $texto }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-white/35">
                <span>Barbacoa 039 · Sistema POS</span>
                <span>v1.0</span>
            </div>
        </div>
    </div>


    {{-- =========================================================
        PANEL DERECHO (formulario)
    ========================================================== --}}
    <div class="flex-1 flex items-center justify-center px-5 py-10 sm:px-8">
        <div class="w-full max-w-md">

            {{-- Marca en móvil / tablet --}}
            <div class="lg:hidden text-center mb-8">
                <x-brand-mark class="w-16 h-16 mb-4" />
                <h2 class="text-2xl font-black tracking-tight">Barbacoa <span class="text-primary">039</span></h2>
                <p class="text-muted text-sm mt-1">Punto de venta</p>
            </div>

            <div class="mb-7">
                <p class="text-primary text-xs font-bold uppercase tracking-[0.18em] mb-2">Acceso al sistema</p>
                <h1 class="text-3xl font-black tracking-tight">Bienvenido de vuelta</h1>
                <p class="text-muted text-sm mt-2">Ingresa tus credenciales para continuar.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 flex gap-3 rounded-2xl bg-danger/10 border border-danger/15 px-4 py-3.5">
                    <span class="w-8 h-8 rounded-lg bg-danger/15 text-danger flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 8v5m0 3h.01"/></svg>
                    </span>
                    <div class="text-sm text-danger font-medium pt-1.5">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}"
                  class="bg-white rounded-3xl border border-line shadow-[0_20px_60px_rgba(35,26,22,0.08)] p-6 sm:p-8">
                @csrf

                <div class="mb-5">
                    <label for="usuario" class="label">Usuario</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted/70">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a8.25 8.25 0 0 1 15 0"/></svg>
                        </span>
                        <input id="usuario" name="usuario" type="text" value="{{ old('usuario') }}" autofocus autocomplete="username"
                               placeholder="Ingresa tu usuario"
                               class="input !rounded-2xl !bg-surface focus:!bg-white !pl-12 !py-3.5 !text-base sm:!text-sm">
                    </div>
                </div>

                <div class="mb-6">
                    <label for="password" class="label">Contraseña</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-muted/70">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.125a4.125 4.125 0 0 0-8.25 0V10.5m-.75 0h9.75A1.5 1.5 0 0 1 18.75 12v6.375a1.5 1.5 0 0 1-1.5 1.5h-10.5a1.5 1.5 0 0 1-1.5-1.5V12a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
                        </span>
                        <input id="password" name="password" type="password" autocomplete="current-password"
                               placeholder="Ingresa tu contraseña"
                               class="input !rounded-2xl !bg-surface focus:!bg-white !pl-12 !pr-12 !py-3.5 !text-base sm:!text-sm">
                        <button type="button" onclick="alternarPassword()" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-xl text-muted hover:text-ink hover:bg-surfaceAlt flex items-center justify-center" aria-label="Mostrar u ocultar contraseña">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="group w-full flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-primaryDark to-primary text-white font-bold py-3.5 min-h-[52px]
                               shadow-[0_12px_28px_-8px_rgba(178,59,30,0.55)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_16px_32px_-8px_rgba(178,59,30,0.6)]
                               active:translate-y-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-primary/25">
                    Iniciar sesión
                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 19.5 12m0 0-6 7.5M19.5 12H4.5"/></svg>
                </button>
            </form>

            <div class="flex items-center justify-center gap-2 mt-6 text-xs text-muted">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 5.25 6v5.25c0 4.36 2.79 7.92 6.75 9 3.96-1.08 6.75-4.64 6.75-9V6L12 3.75Z"/></svg>
                Acceso exclusivo para personal autorizado
            </div>

            <p class="text-center text-[11px] text-muted/70 mt-3">Barbacoa 039 · Sistema de mesas y ventas · © {{ date('Y') }}</p>
        </div>
    </div>
</div>

<script>
    function alternarPassword() {
        const campo = document.getElementById('password');
        campo.type = campo.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
