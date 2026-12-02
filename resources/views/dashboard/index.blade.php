@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Resumen de hoy</p>
        <p class="text-2xl sm:text-3xl font-extrabold tracking-tight first-letter:uppercase mt-1">{{ $fecha->translatedFormat('l d \d\e F') }}</p>
    </div>
    <a href="{{ route('ventas.index') }}" class="btn btn-secondary w-full sm:w-auto">
        Ver ventas detalladas
        <svg class="w-4 h-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
</div>

@if ($cuentasPorCobrar > 0)
    <a href="{{ route('cobros.index') }}" class="mb-6 flex items-center gap-3 rounded-2xl border-2 border-danger/30 bg-danger/[0.06] px-4 py-3.5 hover:bg-danger/10 transition">
        <span class="w-3 h-3 rounded-full bg-danger animate-pulse shrink-0"></span>
        <span class="flex-1 font-bold text-danger">
            {{ $cuentasPorCobrar }} {{ $cuentasPorCobrar === 1 ? 'mesa pidió la cuenta' : 'mesas pidieron la cuenta' }}
        </span>
        <span class="btn btn-success !min-h-[40px] !py-2">Cobrar</span>
    </a>
@endif

{{-- Total destacado + métodos de pago --}}
<div class="grid grid-cols-2 lg:grid-cols-6 gap-3 sm:gap-4 mb-6">
    <div class="col-span-2 relative overflow-hidden rounded-2xl bg-charcoal text-white p-5 sm:p-6 shadow-card">
        <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-primary/40 blur-2xl"></div>
        <div class="pointer-events-none absolute -left-6 -bottom-16 w-40 h-40 rounded-full bg-accent/20 blur-2xl"></div>
        <div class="relative">
            <p class="text-sm font-semibold text-white/60">Total del día</p>
            <p class="mt-1 text-3xl sm:text-4xl font-extrabold tabular tracking-tight">${{ number_format($totalGeneral, 2) }}</p>
            <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                {{ $numeroVentas }} {{ $numeroVentas == 1 ? 'venta registrada' : 'ventas registradas' }}
            </div>
        </div>
    </div>
    <x-metric-card label="Efectivo" :value="'$' . number_format($totalesPorMetodo['EFECTIVO'], 2)" accent="green" icon="cash" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($totalesPorMetodo['TARJETA'], 2)" accent="blue" icon="card" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($totalesPorMetodo['TRANSFERENCIA'], 2)" accent="amber" icon="bank" />
    <x-metric-card label="No. de ventas" :value="$numeroVentas" accent="ink" icon="ticket" />
</div>

@if ($ventasPorSucursal->isNotEmpty())
    @php $maximoSucursal = max(1, (float) $ventasPorSucursal->max('total')); @endphp
    <div class="card p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="card-title">Ventas por sucursal</h2>
            <span class="text-xs font-semibold text-muted bg-surfaceAlt rounded-full px-2.5 py-1">Hoy</span>
        </div>
        <ul class="space-y-4">
            @foreach ($ventasPorSucursal as $fila)
                <li>
                    <div class="flex items-baseline justify-between gap-3 mb-1.5">
                        <p class="font-semibold truncate {{ $fila['activa'] ? '' : 'text-muted' }}">
                            {{ $fila['nombre'] }}
                            @unless ($fila['activa'])<span class="text-xs font-medium">(inactiva)</span>@endunless
                        </p>
                        <p class="shrink-0 text-sm">
                            <span class="font-extrabold tabular">${{ number_format($fila['total'], 2) }}</span>
                            <span class="text-muted tabular">· {{ $fila['ventas'] }} {{ $fila['ventas'] === 1 ? 'venta' : 'ventas' }}</span>
                        </p>
                    </div>
                    <div class="h-2.5 rounded-full bg-surfaceAlt overflow-hidden">
                        <div class="h-full rounded-full bg-primary" style="width: {{ round(($fila['total'] / $maximoSucursal) * 100, 1) }}%"></div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 mb-6">
    <div class="lg:col-span-2 card p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="card-title">Ventas por mesero</h2>
            <span class="text-xs font-semibold text-muted bg-surfaceAlt rounded-full px-2.5 py-1">Hoy</span>
        </div>
        @if ($ventasPorMesero->isEmpty())
            <div class="py-12 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-surfaceAlt text-muted flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 20V10m6 10V4m6 16v-7"/></svg>
                </div>
                <p class="text-sm text-muted">Aún no hay ventas registradas hoy.</p>
            </div>
        @else
            <div class="relative h-64 sm:h-72">
                <canvas id="chartMeseros"></canvas>
            </div>
        @endif
    </div>

    <div class="card p-5">
        <h2 class="card-title mb-4">Métodos de pago</h2>
        @if ($totalGeneral > 0)
            <div class="relative h-64 sm:h-72">
                <canvas id="chartMetodos"></canvas>
            </div>
        @else
            <div class="py-12 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-surfaceAlt text-muted flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm-1 5h20"/></svg>
                </div>
                <p class="text-sm text-muted">Sin ventas todavía.</p>
            </div>
        @endif
    </div>
</div>

<div class="card p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="card-title">Estado de mesas</h2>
        <a href="{{ route('mesas.index') }}" class="text-sm font-semibold text-primary hover:text-primaryDark">Ver mesas</a>
    </div>
    @php
        $estadoLabels = [
            'DISPONIBLE' => ['label' => 'Disponibles', 'dot' => 'bg-success', 'text' => 'text-success', 'bg' => 'bg-success/[0.07]'],
            'OCUPADA' => ['label' => 'Ocupadas', 'dot' => 'bg-info', 'text' => 'text-info', 'bg' => 'bg-info/[0.07]'],
            'CUENTA_SOLICITADA' => ['label' => 'Cuenta solicitada', 'dot' => 'bg-danger', 'text' => 'text-danger', 'bg' => 'bg-danger/[0.07]'],
            'PAGADA' => ['label' => 'Pagadas (por cerrar)', 'dot' => 'bg-muted', 'text' => 'text-muted', 'bg' => 'bg-surfaceAlt/70'],
        ];
    @endphp
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach ($estadoLabels as $estado => $info)
            <div class="rounded-xl {{ $info['bg'] }} px-4 py-3.5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $info['dot'] }} {{ $estado === 'CUENTA_SOLICITADA' && ($mesasPorEstado[$estado] ?? 0) > 0 ? 'animate-pulse' : '' }}"></span>
                    <p class="text-xs font-semibold text-muted truncate">{{ $info['label'] }}</p>
                </div>
                <p class="mt-1 text-2xl font-extrabold tabular {{ $info['text'] }}">{{ $mesasPorEstado[$estado] ?? 0 }}</p>
            </div>
        @endforeach
    </div>
</div>

@if ($ventasPorMesero->isNotEmpty() || $totalGeneral > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#6E6058';

    @if ($ventasPorMesero->isNotEmpty())
    new Chart(document.getElementById('chartMeseros'), {
        type: 'bar',
        data: {
            labels: @json($ventasPorMesero->keys()),
            datasets: [{
                data: @json($ventasPorMesero->pluck('total')),
                backgroundColor: '#B23B1E',
                hoverBackgroundColor: '#8A2C16',
                borderRadius: 8,
                maxBarThickness: 42,
            }],
        },
        options: {
            maintainAspectRatio: false,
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
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, padding: 14 } } },
        },
    });
    @endif
</script>
@endif
@endsection
