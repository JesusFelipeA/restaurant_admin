@extends('layouts.app')

@section('title', 'Corte de caja')

@section('content')
@php
    $metodos = [
        ['label' => 'Efectivo', 'valor' => (float) $corte->total_efectivo, 'bar' => 'bg-success', 'text' => 'text-success'],
        ['label' => 'Tarjeta', 'valor' => (float) $corte->total_tarjeta, 'bar' => 'bg-info', 'text' => 'text-info'],
        ['label' => 'Transferencia', 'valor' => (float) $corte->total_transferencia, 'bar' => 'bg-warning', 'text' => 'text-warning'],
    ];
    $totalCorte = (float) $corte->total_general;
@endphp

<style>
    @media print {
        body { background: #fff !important; }
        #sidebar, #sidebarOverlay, header, .no-print { display: none !important; }
        main { padding: 0 !important; }
        .print-full { grid-template-columns: 1fr !important; }
        .card { box-shadow: none !important; }
    }
</style>

<div class="no-print flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('cortes.index', ['mes' => $corte->fecha->format('Y-m')]) }}" class="w-11 h-11 rounded-xl bg-white border border-line shadow-soft flex items-center justify-center text-muted hover:text-primary hover:border-primary transition shrink-0" aria-label="Regresar">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Corte #{{ $corte->id }}</p>
            <p class="text-xl sm:text-2xl font-extrabold tracking-tight first-letter:uppercase">{{ $corte->fecha->translatedFormat('l d \d\e F Y') }}</p>
        </div>
    </div>
    <div class="grid grid-cols-2 sm:flex gap-2">
        <a href="{{ route('ventas.index', ['fecha' => $corte->fecha->toDateString()]) }}" class="btn btn-secondary">Ventas del día</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6v-8Z"/></svg>
            Imprimir
        </button>
    </div>
</div>

@if ($cambiosDesdeCorte)
    <div class="no-print mb-5 flex gap-3 rounded-2xl border border-warning/25 bg-warning/10 text-warning px-4 py-3 text-sm font-medium">
        <span class="w-7 h-7 rounded-lg bg-warning/15 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 8v5m0 3h.01"/></svg>
        </span>
        <p class="pt-1">Las ventas de este día cambiaron después del corte ({{ $pagos->count() }} ventas por ${{ number_format($pagos->sum('total'), 2) }} actualmente). Si quieres actualizarlo, vuelve a generar el corte desde Ventas.</p>
    </div>
@endif

<div class="print-full grid grid-cols-1 lg:grid-cols-5 gap-4 sm:gap-6">
    {{-- Ticket del corte --}}
    <div class="lg:col-span-2 card overflow-hidden self-start">
        <div class="relative bg-charcoal text-white px-6 py-6 overflow-hidden">
            <div class="pointer-events-none absolute -right-10 -top-12 w-40 h-40 rounded-full bg-primary/40 blur-2xl"></div>
            <div class="relative flex items-center gap-3">
                <x-brand-mark class="w-11 h-11" />
                <div>
                    <p class="font-extrabold">Barbacoa <span class="text-accent">039</span></p>
                    <p class="text-[11px] uppercase tracking-[0.18em] text-white/50">Corte de caja · {{ $corte->sucursal?->nombre ?? 'Todas las sucursales' }}</p>
                </div>
            </div>
            <p class="relative mt-5 text-sm text-white/60">Total del corte</p>
            <p class="relative text-4xl font-extrabold tabular tracking-tight">${{ number_format($totalCorte, 2) }}</p>
        </div>

        <div class="p-6 space-y-5">
            <div class="space-y-4">
                @foreach ($metodos as $metodo)
                    @php $porcentaje = $totalCorte > 0 ? round($metodo['valor'] / $totalCorte * 100) : 0; @endphp
                    <div>
                        <div class="flex items-center justify-between text-sm mb-1.5">
                            <span class="font-semibold">{{ $metodo['label'] }}</span>
                            <span class="tabular"><span class="text-muted text-xs mr-1.5">{{ $porcentaje }}%</span><span class="font-bold {{ $metodo['text'] }}">${{ number_format($metodo['valor'], 2) }}</span></span>
                        </div>
                        <div class="h-2 rounded-full bg-surfaceAlt overflow-hidden">
                            <div class="h-full rounded-full {{ $metodo['bar'] }}" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <dl class="border-t border-dashed border-line pt-4 space-y-2.5 text-sm">
                <div class="flex justify-between"><dt class="text-muted">Fecha del corte</dt><dd class="font-semibold tabular">{{ $corte->fecha->format('d/m/Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Número de ventas</dt><dd class="font-semibold tabular">{{ $corte->numero_ventas }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Ticket promedio</dt><dd class="font-semibold tabular">${{ number_format($corte->numero_ventas ? $totalCorte / $corte->numero_ventas : 0, 2) }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Sucursal</dt><dd class="font-semibold text-right">{{ $corte->sucursal?->nombre ?? 'Todas' }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-muted">Generado por</dt><dd class="font-semibold text-right">{{ $corte->usuario->nombre ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted">Registrado</dt><dd class="font-semibold tabular">{{ $corte->created_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Pagos del día --}}
    <div class="lg:col-span-3 card overflow-hidden self-start">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <h2 class="card-title">Pagos del día</h2>
            <span class="text-xs font-semibold text-muted bg-surfaceAlt rounded-full px-2.5 py-1">{{ $pagos->count() }}</span>
        </div>

        @if ($pagos->isEmpty())
            <p class="px-5 py-12 text-center text-sm text-muted">No hay pagos registrados para este día.</p>
        @else
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="table-head">
                        <tr>
                            <th>Hora</th>
                            <th>Mesa</th>
                            <th>Mesero</th>
                            <th>Método</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        @foreach ($pagos as $pago)
                            <tr>
                                <td class="text-muted tabular">{{ $pago->fecha_hora->format('H:i') }}</td>
                                <td class="font-semibold">Mesa {{ $pago->mesa->numero ?? '—' }}</td>
                                <td>{{ $pago->mesero->nombre ?? '—' }}</td>
                                <td><x-metodo-badge :metodo="$pago->metodo_pago" /></td>
                                <td class="text-right font-bold tabular">${{ number_format($pago->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-surfaceAlt/60">
                            <td colspan="4" class="px-5 py-3 font-bold">Total</td>
                            <td class="px-5 py-3 text-right font-extrabold tabular">${{ number_format($pagos->sum('total'), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <ul class="sm:hidden divide-y divide-surfaceAlt">
                @foreach ($pagos as $pago)
                    <li class="px-4 py-3.5 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-surfaceAlt flex flex-col items-center justify-center shrink-0">
                            <span class="text-[9px] font-bold uppercase text-muted leading-none">Mesa</span>
                            <span class="text-base font-extrabold leading-tight">{{ $pago->mesa->numero ?? '—' }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold truncate">{{ $pago->mesero->nombre ?? '—' }}</p>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="text-xs text-muted tabular">{{ $pago->fecha_hora->format('H:i') }}</span>
                                <x-metodo-badge :metodo="$pago->metodo_pago" />
                            </div>
                        </div>
                        <p class="font-extrabold tabular">${{ number_format($pago->total, 2) }}</p>
                    </li>
                @endforeach
                <li class="px-4 py-3.5 flex justify-between bg-surfaceAlt/60 font-bold">
                    <span>Total</span>
                    <span class="tabular">${{ number_format($pagos->sum('total'), 2) }}</span>
                </li>
            </ul>
        @endif
    </div>
</div>
@endsection
