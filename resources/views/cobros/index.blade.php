@extends('layouts.app')

@section('title', 'Cuentas por cobrar')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
    <p class="text-sm text-muted">Las cuentas que piden los meseros aparecen aquí. Esta pantalla se actualiza sola cada 20 segundos.</p>
    <span id="ultimaActualizacion" class="text-xs text-muted tabular shrink-0">Actualizado {{ now()->format('H:i:s') }}</span>
</div>

{{-- ===================================================== --}}
{{-- PIDIERON LA CUENTA --}}
{{-- ===================================================== --}}
<section class="mb-8">
    <div class="flex items-center gap-2 mb-3">
        <span class="w-2.5 h-2.5 rounded-full bg-danger {{ $porCobrar->isNotEmpty() ? 'animate-pulse' : '' }}"></span>
        <h2 class="font-extrabold text-lg">Pidieron la cuenta</h2>
        <span class="text-xs font-bold rounded-full bg-danger/10 text-danger px-2.5 py-1">{{ $porCobrar->count() }}</span>
    </div>

    @if ($porCobrar->isEmpty())
        <div class="card p-8 text-center">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-success/10 text-success flex items-center justify-center mb-3">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
            <p class="font-semibold">No hay cuentas pendientes</p>
            <p class="text-sm text-muted mt-1">Cuando un mesero pida la cuenta, aparecerá aquí.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($porCobrar as $orden)
                <a href="{{ route('cobros.show', $orden) }}"
                   class="card relative overflow-hidden p-5 border-2 !border-danger/30 hover:shadow-card hover:-translate-y-0.5 transition-all">
                    <span class="absolute inset-x-0 top-0 h-1.5 bg-danger"></span>
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-16 h-16 rounded-2xl bg-danger/10 text-danger flex flex-col items-center justify-center shrink-0">
                            <span class="text-[9px] font-bold uppercase tracking-wider opacity-70 leading-none">Mesa</span>
                            <span class="text-3xl font-black leading-none mt-0.5 tabular">{{ $orden->mesa->numero }}</span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold text-muted">Total</p>
                            <p class="text-2xl font-extrabold tabular">${{ number_format($orden->total, 2) }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm">
                        <span class="text-muted truncate">
                            @if ($mostrarSucursal)<span class="font-semibold text-ink">{{ $orden->mesa->sucursal?->nombre ?? 'Sin sucursal' }}</span> · @endif
                            {{ $orden->mesero->nombre ?? '—' }} · {{ $orden->detalle_count }} productos
                        </span>
                        <span class="text-xs text-muted shrink-0">Pidió {{ $orden->updated_at?->diffForHumans(short: true) }}</span>
                    </div>
                    <div class="mt-4 flex gap-2">
                        <span role="button" tabindex="0" title="Imprimir cuenta" aria-label="Imprimir cuenta"
                              onclick="event.preventDefault(); event.stopPropagation(); imprimirTicket('{{ route('tickets.orden', $orden) }}')"
                              class="btn btn-secondary shrink-0 !px-4">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                        </span>
                        <span class="btn btn-success flex-1">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h18v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8Zm0 0 2-4h14l2 4M12 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/></svg>
                            Cobrar
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

{{-- ===================================================== --}}
{{-- POR LIBERAR --}}
{{-- ===================================================== --}}
@if ($porLiberar->isNotEmpty())
    <section class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="w-2.5 h-2.5 rounded-full bg-muted"></span>
            <h2 class="font-extrabold text-lg">Pagadas, por liberar</h2>
            <span class="text-xs font-bold rounded-full bg-black/5 text-muted px-2.5 py-1">{{ $porLiberar->count() }}</span>
        </div>
        <div class="flex flex-wrap gap-3">
            @foreach ($porLiberar as $mesa)
                <form method="POST" action="{{ route('cobros.liberar', $mesa) }}">
                    @csrf
                    <button type="submit" class="card flex items-center gap-3 pl-3 pr-4 py-3 hover:shadow-card transition">
                        <span class="w-11 h-11 rounded-xl bg-surfaceAlt flex items-center justify-center text-lg font-black tabular">{{ $mesa->numero }}</span>
                        <span class="text-left">
                            <span class="block text-sm font-bold">Mesa {{ $mesa->numero }}@if ($mostrarSucursal) · {{ $mesa->sucursal?->nombre ?? 'Sin sucursal' }}@endif</span>
                            <span class="block text-xs font-semibold text-success">Liberar mesa</span>
                        </span>
                    </button>
                </form>
            @endforeach
        </div>
    </section>
@endif

{{-- ===================================================== --}}
{{-- MESAS EN CONSUMO --}}
{{-- ===================================================== --}}
<section>
    <div class="flex items-center gap-2 mb-3">
        <span class="w-2.5 h-2.5 rounded-full bg-info"></span>
        <h2 class="font-extrabold text-lg">Mesas en consumo</h2>
        <span class="text-xs font-bold rounded-full bg-info/10 text-info px-2.5 py-1">{{ $enConsumo->count() }}</span>
    </div>

    @if ($enConsumo->isEmpty())
        <p class="card p-6 text-center text-sm text-muted">No hay otras mesas abiertas.</p>
    @else
        <div class="card overflow-hidden">
            <ul class="divide-y divide-surfaceAlt">
                @foreach ($enConsumo as $orden)
                    <li>
                        <a href="{{ route('cobros.show', $orden) }}" class="flex items-center gap-3 px-4 sm:px-5 py-3.5 hover:bg-surfaceAlt/40 transition">
                            <span class="w-11 h-11 rounded-xl bg-info/10 text-info flex items-center justify-center text-lg font-black tabular shrink-0">{{ $orden->mesa->numero }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold truncate">{{ $orden->mesero->nombre ?? '—' }}</span>
                                <span class="block text-xs text-muted">
                                    @if ($mostrarSucursal){{ $orden->mesa->sucursal?->nombre ?? 'Sin sucursal' }} · @endif{{ $orden->detalle_count }} productos · abierta {{ $orden->created_at?->diffForHumans(short: true) }}
                                </span>
                            </span>
                            <span class="font-extrabold tabular">${{ number_format($orden->total, 2) }}</span>
                            <svg class="w-4 h-4 text-muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <p class="text-xs text-muted mt-2">También puedes cobrar una mesa que todavía no pidió la cuenta, si el cliente paga directo en caja.</p>
    @endif
</section>

<script>
    // Recarga cada 20 s, salvo si la pestaña está oculta o el menú móvil está abierto.
    setInterval(function () {
        if (document.hidden) return;
        const menuAbierto = window.innerWidth < 1024 && !document.getElementById('sidebar').classList.contains('-translate-x-full');
        if (!menuAbierto && !document.getElementById('marcoTicket')) location.reload();
    }, 20000);
</script>
@endsection
