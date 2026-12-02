@extends('layouts.mesero')

@section('title', 'Mesas')

@section('content')
@php
    $usuarioId = auth()->id();
    $estilos = [
        'DISPONIBLE' => ['label' => 'Libre', 'card' => 'bg-white border-line', 'num' => 'text-success', 'chip' => 'bg-success/10 text-success', 'band' => 'bg-success'],
        'OCUPADA' => ['label' => 'Ocupada', 'card' => 'bg-info/[0.06] border-info/30', 'num' => 'text-info', 'chip' => 'bg-info/15 text-info', 'band' => 'bg-info'],
        'CUENTA_SOLICITADA' => ['label' => 'Pidió cuenta', 'card' => 'bg-danger/[0.06] border-danger/40', 'num' => 'text-danger', 'chip' => 'bg-danger/15 text-danger', 'band' => 'bg-danger'],
        'PAGADA' => ['label' => 'Pagada', 'card' => 'bg-surfaceAlt border-line', 'num' => 'text-muted', 'chip' => 'bg-black/5 text-muted', 'band' => 'bg-muted'],
    ];
    $conteo = $mesas->countBy('estado');
@endphp

{{-- Resumen del mesero --}}
<div class="grid grid-cols-2 gap-3 mb-4">
    <div class="rounded-2xl bg-white border border-line shadow-soft p-4">
        <p class="text-xs font-semibold text-muted">Mis ventas de hoy</p>
        <p class="text-2xl font-extrabold tabular text-primary mt-0.5">${{ number_format($misVentasHoy, 2) }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-line shadow-soft p-4">
        <p class="text-xs font-semibold text-muted">Cuentas cobradas</p>
        <p class="text-2xl font-extrabold tabular mt-0.5">{{ $misCuentasHoy }}</p>
    </div>
</div>

{{-- Filtros --}}
<div class="flex gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 mb-4" id="filtrosMesas">
    @foreach ([
        'todas' => 'Todas · ' . $mesas->count(),
        'mias' => 'Mis mesas',
        'DISPONIBLE' => 'Libres · ' . ($conteo['DISPONIBLE'] ?? 0),
        'OCUPADA' => 'Ocupadas · ' . ($conteo['OCUPADA'] ?? 0),
        'CUENTA_SOLICITADA' => 'Piden cuenta · ' . ($conteo['CUENTA_SOLICITADA'] ?? 0),
        'PAGADA' => 'Por liberar · ' . ($conteo['PAGADA'] ?? 0),
    ] as $filtro => $texto)
        <button type="button" data-filtro="{{ $filtro }}"
                class="filtro-mesa shrink-0 whitespace-nowrap rounded-full border px-4 h-10 text-sm font-semibold transition
                       {{ $filtro === 'todas' ? 'bg-charcoal text-white border-charcoal' : 'bg-white text-muted border-line' }}">
            {{ $texto }}
        </button>
    @endforeach
</div>

{{-- Mesas --}}
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
    @forelse ($mesas as $mesa)
        @php
            $orden = $mesa->ordenActiva;
            $estilo = $estilos[$mesa->estado] ?? $estilos['DISPONIBLE'];
            $esMia = $orden && (int) $orden->mesero_id === (int) $usuarioId;
        @endphp

        <div class="mesa-item" data-estado="{{ $mesa->estado }}" data-mia="{{ $esMia ? '1' : '0' }}">
            @if ($orden)
                <a href="{{ route('meseros.ordenes.show', $orden) }}"
                   class="relative block h-full rounded-2xl border-2 {{ $estilo['card'] }} p-4 shadow-soft active:scale-[0.98] transition overflow-hidden">
            @elseif ($mesa->estado === 'PAGADA' || $mesa->estado === 'CUENTA_SOLICITADA')
                <form method="POST" action="{{ route('meseros.mesas.liberar', $mesa) }}" class="h-full">
                    @csrf
                    <button type="submit" class="relative text-left w-full h-full rounded-2xl border-2 {{ $estilo['card'] }} p-4 shadow-soft active:scale-[0.98] transition overflow-hidden">
            @else
                <form method="POST" action="{{ route('meseros.mesas.abrir', $mesa) }}" class="h-full">
                    @csrf
                    <button type="submit" class="relative text-left w-full h-full rounded-2xl border-2 {{ $estilo['card'] }} p-4 shadow-soft active:scale-[0.98] transition overflow-hidden">
            @endif

                <span class="absolute inset-x-0 top-0 h-1 {{ $estilo['band'] }}"></span>
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-muted">Mesa</p>
                        <p class="text-4xl font-black leading-none tabular {{ $estilo['num'] }}">{{ $mesa->numero }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-muted">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/></svg>
                        {{ $mesa->capacidad }}
                    </span>
                </div>

                <span class="mt-3 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $estilo['chip'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $estilo['band'] }} {{ $mesa->estado === 'CUENTA_SOLICITADA' ? 'animate-pulse' : '' }}"></span>
                    {{ $estilo['label'] }}
                </span>

                @if ($orden)
                    <p class="mt-2 text-lg font-extrabold tabular">${{ number_format($orden->total, 2) }}</p>
                    <p class="text-xs text-muted truncate">
                        {{ $orden->detalle_count }} {{ $orden->detalle_count == 1 ? 'producto' : 'productos' }}
                        · {{ $esMia ? 'Tú' : ($orden->mesero->nombre ?? '—') }}
                    </p>
                    <p class="text-[11px] text-muted mt-0.5">Abierta {{ $orden->created_at?->diffForHumans(short: true) }}</p>
                @elseif ($mesa->estado === 'PAGADA' || $mesa->estado === 'CUENTA_SOLICITADA')
                    <p class="mt-3 text-sm font-bold text-ink flex items-center gap-1.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Tocar para liberar
                    </p>
                @else
                    <p class="mt-3 text-sm font-bold text-success flex items-center gap-1.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        Abrir orden
                    </p>
                @endif

            @if ($orden)
                </a>
            @else
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div class="col-span-full rounded-2xl bg-white border border-line p-10 text-center">
            <p class="font-bold">No hay mesas registradas</p>
            <p class="text-sm text-muted mt-1">Pide a un administrador que las dé de alta.</p>
        </div>
    @endforelse
</div>

<p id="sinResultados" class="hidden text-center text-sm text-muted py-10">No hay mesas con este filtro.</p>
@endsection

@push('scripts')
<script>
    (function () {
        const botones = document.querySelectorAll('.filtro-mesa');
        const mesas = document.querySelectorAll('.mesa-item');
        const vacio = document.getElementById('sinResultados');

        function aplicar(filtro) {
            let visibles = 0;
            mesas.forEach(function (mesa) {
                const mostrar = filtro === 'todas'
                    || (filtro === 'mias' && mesa.dataset.mia === '1')
                    || mesa.dataset.estado === filtro;
                mesa.classList.toggle('hidden', !mostrar);
                if (mostrar) visibles++;
            });
            vacio.classList.toggle('hidden', visibles > 0);
            botones.forEach(function (boton) {
                const activo = boton.dataset.filtro === filtro;
                boton.classList.toggle('bg-charcoal', activo);
                boton.classList.toggle('text-white', activo);
                boton.classList.toggle('border-charcoal', activo);
                boton.classList.toggle('bg-white', !activo);
                boton.classList.toggle('text-muted', !activo);
                boton.classList.toggle('border-line', !activo);
            });
            sessionStorage.setItem('filtroMesas', filtro);
        }

        botones.forEach(function (boton) {
            boton.addEventListener('click', function () { aplicar(boton.dataset.filtro); });
        });

        aplicar(sessionStorage.getItem('filtroMesas') || 'todas');

        // Actualiza el mapa de mesas cada 30 s mientras la pantalla está visible
        setInterval(function () {
            const menuAbierto = !document.getElementById('menuUsuario').classList.contains('hidden');
            if (!document.hidden && !menuAbierto) {
                location.reload();
            }
        }, 30000);
    })();
</script>
@endpush
