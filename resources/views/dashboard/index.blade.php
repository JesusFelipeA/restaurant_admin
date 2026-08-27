@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Dashboard — {{ $fecha->translatedFormat('l d \d\e F') }}</h1>
    <a href="{{ route('ventas.index') }}" class="text-primary font-semibold text-sm hover:underline">Ver ventas detalladas →</a>
</div>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <x-metric-card label="Total del día" :value="'$' . number_format($totalGeneral, 2)" />
    <x-metric-card label="Efectivo" :value="'$' . number_format($totalesPorMetodo['EFECTIVO'], 2)" accent="text-[#2F7D4F]" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($totalesPorMetodo['TARJETA'], 2)" accent="text-[#3B6B8C]" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($totalesPorMetodo['TRANSFERENCIA'], 2)" accent="text-[#C97A1A]" />
    <x-metric-card label="No. de ventas" :value="$numeroVentas" />
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5">
        <h2 class="font-bold mb-3">Ventas por mesero (hoy)</h2>
        @forelse ($ventasPorMesero as $mesero => $datos)
            <div class="flex justify-between py-2 border-b border-[#F3EBE2] last:border-0">
                <span>{{ $mesero }}</span>
                <span class="font-semibold">${{ number_format($datos['total'], 2) }} · {{ $datos['ventas'] }} ventas</span>
            </div>
        @empty
            <p class="text-sm text-[#6B5D53]">Aún no hay ventas registradas hoy.</p>
        @endforelse
    </div>

    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5">
        <h2 class="font-bold mb-3">Estado de mesas</h2>
        @php
            $estadoLabels = [
                'DISPONIBLE' => ['label' => 'Disponibles', 'color' => 'text-[#2F7D4F]'],
                'OCUPADA' => ['label' => 'Ocupadas', 'color' => 'text-[#3B6B8C]'],
                'CUENTA_SOLICITADA' => ['label' => 'Cuenta solicitada', 'color' => 'text-[#B23A2E]'],
                'PAGADA' => ['label' => 'Pagadas (por cerrar)', 'color' => 'text-[#6B5D53]'],
            ];
        @endphp
        @foreach ($estadoLabels as $estado => $info)
            <div class="flex justify-between py-2 border-b border-[#F3EBE2] last:border-0">
                <span>{{ $info['label'] }}</span>
                <span class="font-semibold {{ $info['color'] }}">{{ $mesasPorEstado[$estado] ?? 0 }}</span>
            </div>
        @endforeach
    </div>
</div>
@endsection
