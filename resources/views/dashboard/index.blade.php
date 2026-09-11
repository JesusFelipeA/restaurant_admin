@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-muted">Resumen de hoy</p>
        <p class="text-lg font-bold">{{ $fecha->translatedFormat('l d \d\e F') }}</p>
    </div>
    <a href="{{ route('ventas.index') }}"
       class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-primaryDark bg-primary/10 hover:bg-primary/15 px-4 py-2 rounded-xl transition">
        Ver ventas detalladas
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
</div>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <x-metric-card label="Total del día" :value="'$' . number_format($totalGeneral, 2)" accent="primary" icon="coin" />
    <x-metric-card label="Efectivo" :value="'$' . number_format($totalesPorMetodo['EFECTIVO'], 2)" accent="green" icon="cash" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($totalesPorMetodo['TARJETA'], 2)" accent="blue" icon="card" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($totalesPorMetodo['TRANSFERENCIA'], 2)" accent="amber" icon="bank" />
    <x-metric-card label="No. de ventas" :value="$numeroVentas" accent="ink" icon="ticket" />
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-5">
        <h2 class="font-bold mb-4">Ventas por mesero (hoy)</h2>
        @if ($ventasPorMesero->isEmpty())
            <p class="text-sm text-muted py-8 text-center">Aún no hay ventas registradas hoy.</p>
        @else
            <canvas id="chartMeseros" height="220"></canvas>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-5">
        <h2 class="font-bold mb-4">Métodos de pago</h2>
        @if ($totalGeneral > 0)
            <canvas id="chartMetodos" height="220"></canvas>
        @else
            <p class="text-sm text-muted py-8 text-center">Sin ventas todavía.</p>
        @endif
    </div>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft p-5">
    <h2 class="font-bold mb-4">Estado de mesas</h2>
    @php
        $estadoLabels = [
            'DISPONIBLE' => ['label' => 'Disponibles', 'dot' => 'bg-[#2F7D4F]'],
            'OCUPADA' => ['label' => 'Ocupadas', 'dot' => 'bg-[#3B6B8C]'],
            'CUENTA_SOLICITADA' => ['label' => 'Cuenta solicitada', 'dot' => 'bg-[#B23A2E]'],
            'PAGADA' => ['label' => 'Pagadas (por cerrar)', 'dot' => 'bg-[#6B5D53]'],
        ];
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach ($estadoLabels as $estado => $info)
            <div class="flex items-center gap-3 rounded-xl bg-surfaceAlt/60 px-4 py-3">
                <span class="w-2.5 h-2.5 rounded-full {{ $info['dot'] }}"></span>
                <div>
                    <p class="text-xs text-muted">{{ $info['label'] }}</p>
                    <p class="text-lg font-bold">{{ $mesasPorEstado[$estado] ?? 0 }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>

@if ($ventasPorMesero->isNotEmpty() || $totalGeneral > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#6B5D53';

    @if ($ventasPorMesero->isNotEmpty())
    new Chart(document.getElementById('chartMeseros'), {
        type: 'bar',
        data: {
            labels: @json($ventasPorMesero->keys()),
            datasets: [{
                data: @json($ventasPorMesero->pluck('total')),
                backgroundColor: '#B5472B',
                borderRadius: 8,
                maxBarThickness: 42,
            }],
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#F3EBE2' }, ticks: { callback: v => '$' + v } },
                x: { grid: { display: false } },
            },
        },
    });
    @endif

    @if ($totalGeneral > 0)
    new Chart(document.getElementById('chartMetodos'), {
        type: 'doughnut',
        data: {
            labels: ['Efectivo', 'Tarjeta', 'Transferencia'],
            datasets: [{
                data: [
                    {{ $totalesPorMetodo['EFECTIVO'] }},
                    {{ $totalesPorMetodo['TARJETA'] }},
                    {{ $totalesPorMetodo['TRANSFERENCIA'] }},
                ],
                backgroundColor: ['#2F7D4F', '#3B6B8C', '#C97A1A'],
                borderWidth: 0,
            }],
        },
        options: {
            cutout: '68%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, padding: 14 } } },
        },
    });
    @endif
</script>
@endif
@endsection
