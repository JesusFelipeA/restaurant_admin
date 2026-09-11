@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-muted">Reporte de ventas</p>
        <p class="text-lg font-bold">{{ $fecha->translatedFormat('l d \d\e F Y') }}</p>
    </div>
    <form method="POST" action="{{ route('ventas.corte') }}">
        @csrf
        <input type="hidden" name="fecha" value="{{ $fecha->toDateString() }}">
        <button type="submit" class="inline-flex items-center gap-2 bg-secondary text-white font-semibold px-4 py-2.5 rounded-xl hover:opacity-90 shadow-soft transition">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            Generar corte de caja
        </button>
    </form>
</div>

<form method="GET" class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-xs font-semibold text-muted mb-1">Fecha</label>
        <input type="date" name="fecha" value="{{ $fecha->toDateString() }}" class="rounded-xl border border-[#E4D8CB] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
    </div>
    <div>
        <label class="block text-xs font-semibold text-muted mb-1">Mesero</label>
        <select name="mesero_id" class="rounded-xl border border-[#E4D8CB] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
            <option value="">Todos</option>
            @foreach ($meseros as $mesero)
                <option value="{{ $mesero->id }}" @selected(($filtros['mesero_id'] ?? null) == $mesero->id)>{{ $mesero->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-muted mb-1">Mesa</label>
        <select name="mesa_id" class="rounded-xl border border-[#E4D8CB] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
            <option value="">Todas</option>
            @foreach ($mesas as $mesa)
                <option value="{{ $mesa->id }}" @selected(($filtros['mesa_id'] ?? null) == $mesa->id)>Mesa {{ $mesa->numero }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold text-muted mb-1">Método</label>
        <select name="metodo_pago" class="rounded-xl border border-[#E4D8CB] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
            <option value="">Todos</option>
            <option value="EFECTIVO" @selected(($filtros['metodo_pago'] ?? null) === 'EFECTIVO')>Efectivo</option>
            <option value="TARJETA" @selected(($filtros['metodo_pago'] ?? null) === 'TARJETA')>Tarjeta</option>
            <option value="TRANSFERENCIA" @selected(($filtros['metodo_pago'] ?? null) === 'TRANSFERENCIA')>Transferencia</option>
        </select>
    </div>
    <button type="submit" class="bg-primary text-white font-semibold px-4 py-2 rounded-xl text-sm hover:bg-primaryDark shadow-soft transition">Filtrar</button>
</form>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <x-metric-card label="Total" :value="'$' . number_format($totalGeneral, 2)" accent="primary" icon="coin" />
    <x-metric-card label="Efectivo" :value="'$' . number_format($totales['EFECTIVO'], 2)" accent="green" icon="cash" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($totales['TARJETA'], 2)" accent="blue" icon="card" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($totales['TRANSFERENCIA'], 2)" accent="amber" icon="bank" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surfaceAlt/70 text-left text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-5 py-3 font-semibold">Hora</th>
                    <th class="px-5 py-3 font-semibold">Mesa</th>
                    <th class="px-5 py-3 font-semibold">Mesero</th>
                    <th class="px-5 py-3 font-semibold">Método</th>
                    <th class="px-5 py-3 font-semibold text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F3EBE2]">
                @forelse ($ventas as $venta)
                    <tr class="hover:bg-surfaceAlt/40 transition">
                        <td class="px-5 py-3.5 text-muted">{{ $venta->fecha_hora->format('H:i') }}</td>
                        <td class="px-5 py-3.5 font-medium">Mesa {{ $venta->mesa->numero ?? '—' }}</td>
                        <td class="px-5 py-3.5">{{ $venta->mesero->nombre ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            <x-metodo-badge :metodo="$venta->metodo_pago" />
                        </td>
                        <td class="px-5 py-3.5 text-right font-bold">${{ number_format($venta->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-muted">No hay ventas con estos filtros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-5">
        <h2 class="font-bold mb-3">Más vendidos</h2>
        @forelse ($ventasPorProducto as $producto => $datos)
            <div class="flex justify-between items-center py-2.5 border-b border-[#F3EBE2] last:border-0 text-sm">
                <span class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg bg-primary/10 text-primary text-xs font-bold flex items-center justify-center">{{ $datos['cantidad'] }}</span>
                    {{ $producto }}
                </span>
                <span class="font-semibold">${{ number_format($datos['total'], 2) }}</span>
            </div>
        @empty
            <p class="text-sm text-muted py-6 text-center">Sin datos para este día.</p>
        @endforelse
    </div>
</div>
@endsection
