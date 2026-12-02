@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Reporte de ventas</p>
        <p class="text-2xl sm:text-3xl font-extrabold tracking-tight first-letter:uppercase mt-1">{{ $fecha->translatedFormat('l d \d\e F Y') }}</p>
    </div>
    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
        <a href="{{ route('cortes.index') }}" class="btn btn-secondary w-full sm:w-auto">
            <svg class="w-5 h-5 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12a1 1 0 0 1 1 1v19l-3-2-2 2-2-2-2 2-2-2-3 2V3a1 1 0 0 1 1-1Zm3 6h6m-6 4h6m-6 4h3"/></svg>
            Ver cortes
        </a>
        <form method="POST" action="{{ route('ventas.corte') }}" class="w-full sm:w-auto">
            @csrf
            <input type="hidden" name="fecha" value="{{ $fecha->toDateString() }}">
            <button type="submit" class="btn btn-success w-full sm:w-auto" @disabled(! $puedeGenerarCorte)
                    @if (! $puedeGenerarCorte) title="Elige una sucursal para generar su corte" @endif>
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                Generar corte de caja
            </button>
        </form>
    </div>
</div>

@unless ($puedeGenerarCorte)
    <p class="mb-5 -mt-2 text-sm text-muted bg-info/[0.07] border border-info/15 rounded-xl px-3.5 py-3">
        Estás viendo las ventas de <span class="font-semibold text-ink">todas las sucursales</span>. Para generar un corte de caja, elige una sucursal en el menú.
    </p>
@endunless

{{-- Filtros --}}
<form method="GET" class="card p-4 sm:p-5 mb-6">
    <div class="flex items-center gap-2 mb-3">
        <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h18l-7 8v6l-4 2v-8L3 5Z"/></svg>
        <p class="text-sm font-bold">Filtros</p>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="col-span-2 lg:col-span-1">
            <label class="block text-xs font-semibold text-muted mb-1">Fecha</label>
            <input type="date" name="fecha" value="{{ $fecha->toDateString() }}" class="input">
        </div>
        <div>
            <label class="block text-xs font-semibold text-muted mb-1">Mesero</label>
            <select name="mesero_id" class="input">
                <option value="">Todos</option>
                @foreach ($meseros as $mesero)
                    <option value="{{ $mesero->id }}" @selected(($filtros['mesero_id'] ?? null) == $mesero->id)>{{ $mesero->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-muted mb-1">Mesa</label>
            <select name="mesa_id" class="input">
                <option value="">Todas</option>
                @foreach ($mesas as $mesa)
                    <option value="{{ $mesa->id }}" @selected(($filtros['mesa_id'] ?? null) == $mesa->id)>Mesa {{ $mesa->numero }}@unless ($puedeGenerarCorte) · {{ $mesa->sucursal?->nombre ?? 'Sin sucursal' }}@endunless</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-2 sm:col-span-1">
            <label class="block text-xs font-semibold text-muted mb-1">Método</label>
            <select name="metodo_pago" class="input">
                <option value="">Todos</option>
                <option value="EFECTIVO" @selected(($filtros['metodo_pago'] ?? null) === 'EFECTIVO')>Efectivo</option>
                <option value="TARJETA" @selected(($filtros['metodo_pago'] ?? null) === 'TARJETA')>Tarjeta</option>
                <option value="TRANSFERENCIA" @selected(($filtros['metodo_pago'] ?? null) === 'TRANSFERENCIA')>Transferencia</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary col-span-2 sm:col-span-1">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.3-4.3M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Z"/></svg>
            Filtrar
        </button>
    </div>
</form>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
    <x-metric-card label="Total" :value="'$' . number_format($totalGeneral, 2)" accent="primary" icon="coin" />
    <x-metric-card label="Efectivo" :value="'$' . number_format($totales['EFECTIVO'], 2)" accent="green" icon="cash" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($totales['TARJETA'], 2)" accent="blue" icon="card" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($totales['TRANSFERENCIA'], 2)" accent="amber" icon="bank" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
    <div class="lg:col-span-2 card overflow-hidden">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <h2 class="card-title">Tickets</h2>
            <span class="text-xs font-semibold text-muted bg-surfaceAlt rounded-full px-2.5 py-1">{{ $ventas->count() }}</span>
        </div>

        {{-- Tabla (tablet / escritorio) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th>Hora</th>
                        <th>Mesa</th>
                        <th>Mesero</th>
                        <th>Método</th>
                        <th class="text-right">Total</th>
                        <th class="w-12"></th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    @forelse ($ventas as $venta)
                        <tr class="hover:bg-surfaceAlt/40 transition">
                            <td class="text-muted tabular">{{ $venta->fecha_hora->format('H:i') }}</td>
                            <td class="font-semibold">
                                Mesa {{ $venta->mesa->numero ?? '—' }}
                                @unless ($puedeGenerarCorte)
                                    <span class="block text-xs font-medium text-muted">{{ $venta->mesa?->sucursal?->nombre ?? 'Sin sucursal' }}</span>
                                @endunless
                            </td>
                            <td>{{ $venta->mesero->nombre ?? '—' }}</td>
                            <td><x-metodo-badge :metodo="$venta->metodo_pago" /></td>
                            <td class="text-right font-extrabold tabular">${{ number_format($venta->total, 2) }}</td>
                            <td class="text-right">@if ($venta->orden_id)<button type="button" onclick="imprimirTicket('{{ route('tickets.orden', $venta->orden_id) }}')" class="w-9 h-9 rounded-lg border border-line text-muted hover:text-primary hover:border-primary inline-flex items-center justify-center transition" title="Reimprimir ticket" aria-label="Reimprimir ticket"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></button>@endif</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="!py-12 text-center text-muted">No hay ventas con estos filtros.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Lista (móvil) --}}
        <ul class="md:hidden divide-y divide-surfaceAlt">
            @forelse ($ventas as $venta)
                <li class="px-4 py-3.5 flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-surfaceAlt flex flex-col items-center justify-center shrink-0">
                        <span class="text-[9px] font-bold uppercase text-muted leading-none">Mesa</span>
                        <span class="text-base font-extrabold leading-tight">{{ $venta->mesa->numero ?? '—' }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold truncate">{{ $venta->mesero->nombre ?? '—' }}</p>
                        @unless ($puedeGenerarCorte)
                            <p class="text-xs text-muted truncate">{{ $venta->mesa?->sucursal?->nombre ?? 'Sin sucursal' }}</p>
                        @endunless
                        <div class="mt-1 flex items-center gap-2">
                            <span class="text-xs text-muted tabular">{{ $venta->fecha_hora->format('H:i') }}</span>
                            <x-metodo-badge :metodo="$venta->metodo_pago" />
                        </div>
                    </div>
                    <p class="font-extrabold tabular">${{ number_format($venta->total, 2) }}</p>
                    @if ($venta->orden_id)<button type="button" onclick="imprimirTicket('{{ route('tickets.orden', $venta->orden_id) }}')" class="w-9 h-9 rounded-lg border border-line text-muted hover:text-primary hover:border-primary inline-flex items-center justify-center transition" title="Reimprimir ticket" aria-label="Reimprimir ticket"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></button>@endif
                </li>
            @empty
                <li class="px-5 py-12 text-center text-sm text-muted">No hay ventas con estos filtros.</li>
            @endforelse
        </ul>
    </div>

    <div class="card p-5 self-start">
        <h2 class="card-title mb-3">Más vendidos</h2>
        @forelse ($ventasPorProducto as $producto => $datos)
            <div class="flex justify-between items-center gap-3 py-2.5 border-b border-surfaceAlt last:border-0 text-sm">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="min-w-[1.75rem] h-7 px-1.5 rounded-lg bg-primary/10 text-primary text-xs font-bold flex items-center justify-center tabular">{{ $datos['cantidad'] }}</span>
                    <span class="truncate">{{ $producto }}</span>
                </span>
                <span class="font-semibold tabular whitespace-nowrap">${{ number_format($datos['total'], 2) }}</span>
            </div>
        @empty
            <p class="text-sm text-muted py-6 text-center">Sin datos para este día.</p>
        @endforelse
    </div>
</div>
@endsection
