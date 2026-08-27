@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Ventas — {{ $fecha->translatedFormat('l d \d\e F Y') }}</h1>
    <form method="POST" action="{{ route('ventas.corte') }}">
        @csrf
        <input type="hidden" name="fecha" value="{{ $fecha->toDateString() }}">
        <button type="submit" class="bg-secondary text-white font-semibold px-4 py-2 rounded-lg hover:opacity-90">
            Generar corte de caja
        </button>
    </form>
</div>

<form method="GET" class="bg-white rounded-2xl border border-[#E4D8CB] p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-xs font-semibold mb-1">Fecha</label>
        <input type="date" name="fecha" value="{{ $fecha->toDateString() }}" class="rounded-lg border border-[#E4D8CB] px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Mesero</label>
        <select name="mesero_id" class="rounded-lg border border-[#E4D8CB] px-3 py-2 text-sm">
            <option value="">Todos</option>
            @foreach ($meseros as $mesero)
                <option value="{{ $mesero->id }}" @selected(($filtros['mesero_id'] ?? null) == $mesero->id)>{{ $mesero->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Mesa</label>
        <select name="mesa_id" class="rounded-lg border border-[#E4D8CB] px-3 py-2 text-sm">
            <option value="">Todas</option>
            @foreach ($mesas as $mesa)
                <option value="{{ $mesa->id }}" @selected(($filtros['mesa_id'] ?? null) == $mesa->id)>Mesa {{ $mesa->numero }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Método</label>
        <select name="metodo_pago" class="rounded-lg border border-[#E4D8CB] px-3 py-2 text-sm">
            <option value="">Todos</option>
            <option value="EFECTIVO" @selected(($filtros['metodo_pago'] ?? null) === 'EFECTIVO')>Efectivo</option>
            <option value="TARJETA" @selected(($filtros['metodo_pago'] ?? null) === 'TARJETA')>Tarjeta</option>
            <option value="TRANSFERENCIA" @selected(($filtros['metodo_pago'] ?? null) === 'TRANSFERENCIA')>Transferencia</option>
        </select>
    </div>
    <button type="submit" class="bg-primary text-white font-semibold px-4 py-2 rounded-lg text-sm">Filtrar</button>
</form>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <x-metric-card label="Total" :value="'$' . number_format($totalGeneral, 2)" />
    <x-metric-card label="Efectivo" :value="'$' . number_format($totales['EFECTIVO'], 2)" accent="text-[#2F7D4F]" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($totales['TARJETA'], 2)" accent="text-[#3B6B8C]" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($totales['TRANSFERENCIA'], 2)" accent="text-[#C97A1A]" />
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 bg-white rounded-2xl border border-[#E4D8CB] overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surfaceAlt text-left">
                <tr>
                    <th class="px-4 py-3">Hora</th>
                    <th class="px-4 py-3">Mesa</th>
                    <th class="px-4 py-3">Mesero</th>
                    <th class="px-4 py-3">Método</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ventas as $venta)
                    <tr class="border-t border-[#F3EBE2]">
                        <td class="px-4 py-3">{{ $venta->fecha_hora->format('H:i') }}</td>
                        <td class="px-4 py-3">Mesa {{ $venta->mesa->numero ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $venta->mesero->nombre ?? '—' }}</td>
                        <td class="px-4 py-3">{{ ucfirst(strtolower($venta->metodo_pago)) }}</td>
                        <td class="px-4 py-3 text-right font-semibold">${{ number_format($venta->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-[#6B5D53]">No hay ventas con estos filtros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5">
        <h2 class="font-bold mb-3">Más vendidos</h2>
        @forelse ($ventasPorProducto as $producto => $datos)
            <div class="flex justify-between py-2 border-b border-[#F3EBE2] last:border-0 text-sm">
                <span>{{ $datos['cantidad'] }}× {{ $producto }}</span>
                <span class="font-semibold">${{ number_format($datos['total'], 2) }}</span>
            </div>
        @empty
            <p class="text-sm text-[#6B5D53]">Sin datos para este día.</p>
        @endforelse
    </div>
</div>
@endsection
