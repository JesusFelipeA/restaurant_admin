@extends('layouts.app')

@section('title', 'Cortes de caja')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-primary">Historial de cortes</p>
        <p class="text-2xl sm:text-3xl font-extrabold tracking-tight first-letter:uppercase mt-1">{{ $mes->translatedFormat('F Y') }}</p>
    </div>

    <form method="GET" class="flex gap-2 w-full sm:w-auto">
        <input type="month" name="mes" value="{{ $mes->format('Y-m') }}" class="input flex-1 sm:w-48" aria-label="Mes">
        <button type="submit" class="btn btn-primary shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.3-4.3M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Z"/></svg>
            Ver mes
        </button>
    </form>
</div>

{{-- Resumen del mes --}}
<div class="grid grid-cols-2 lg:grid-cols-6 gap-3 sm:gap-4 mb-6">
    <div class="col-span-2 relative overflow-hidden rounded-2xl bg-charcoal text-white p-5 sm:p-6 shadow-card">
        <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-primary/40 blur-2xl"></div>
        <div class="relative">
            <p class="text-sm font-semibold text-white/60">Total del mes (según cortes)</p>
            <p class="mt-1 text-3xl sm:text-4xl font-extrabold tabular tracking-tight">${{ number_format($resumen['GENERAL'], 2) }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
                    {{ $cortes->count() }} {{ $cortes->count() === 1 ? 'corte' : 'cortes' }}
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold">
                    {{ $resumen['VENTAS'] }} ventas
                </span>
            </div>
        </div>
    </div>
    <x-metric-card label="Efectivo" :value="'$' . number_format($resumen['EFECTIVO'], 2)" accent="green" icon="cash" />
    <x-metric-card label="Tarjeta" :value="'$' . number_format($resumen['TARJETA'], 2)" accent="blue" icon="card" />
    <x-metric-card label="Transferencia" :value="'$' . number_format($resumen['TRANSFERENCIA'], 2)" accent="amber" icon="bank" />
    <x-metric-card label="Promedio por corte" :value="'$' . number_format($cortes->count() ? $resumen['GENERAL'] / $cortes->count() : 0, 2)" accent="ink" icon="ticket" />
</div>

<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-line flex items-center justify-between">
        <h2 class="card-title">Cortes registrados</h2>
        <a href="{{ route('ventas.index') }}" class="text-sm font-semibold text-primary hover:text-primaryDark">Generar desde Ventas</a>
    </div>

    @if ($cortes->isEmpty())
        <div class="py-14 px-6 text-center">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-surfaceAlt text-muted flex items-center justify-center mb-3">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12a1 1 0 0 1 1 1v19l-3-2-2 2-2-2-2 2-2-2-3 2V3a1 1 0 0 1 1-1Zm3 6h6m-6 4h6m-6 4h3"/></svg>
            </div>
            <p class="font-semibold">No hay cortes en este mes</p>
            <p class="text-sm text-muted mt-1">Genera uno desde la pantalla de Ventas con el botón “Generar corte de caja”.</p>
        </div>
    @else
        {{-- Tabla (tablet / escritorio) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="table-head">
                    <tr>
                        <th>Fecha</th>
                        <th>Sucursal</th>
                        <th>Generado por</th>
                        <th class="text-right">Ventas</th>
                        <th class="text-right">Efectivo</th>
                        <th class="text-right">Tarjeta</th>
                        <th class="text-right">Transferencia</th>
                        <th class="text-right">Total</th>
                        <th class="text-right"></th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    @foreach ($cortes as $corte)
                        <tr class="hover:bg-surfaceAlt/40 transition">
                            <td>
                                <p class="font-semibold first-letter:uppercase">{{ $corte->fecha->translatedFormat('D d M') }}</p>
                                <p class="text-xs text-muted tabular">{{ $corte->fecha->format('d/m/Y') }}</p>
                            </td>
                            <td class="font-semibold">{{ $corte->sucursal?->nombre ?? 'Todas' }}</td>
                            <td>{{ $corte->usuario->nombre ?? '—' }}</td>
                            <td class="text-right tabular">{{ $corte->numero_ventas }}</td>
                            <td class="text-right tabular text-success">${{ number_format($corte->total_efectivo, 2) }}</td>
                            <td class="text-right tabular text-info">${{ number_format($corte->total_tarjeta, 2) }}</td>
                            <td class="text-right tabular text-warning">${{ number_format($corte->total_transferencia, 2) }}</td>
                            <td class="text-right font-extrabold tabular">${{ number_format($corte->total_general, 2) }}</td>
                            <td class="text-right">
                                <a href="{{ route('cortes.show', $corte) }}" class="link-action text-primary hover:bg-primary/10">Ver detalle</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Lista (móvil) --}}
        <ul class="md:hidden divide-y divide-surfaceAlt">
            @foreach ($cortes as $corte)
                <li>
                    <a href="{{ route('cortes.show', $corte) }}" class="flex items-center gap-3 p-4 active:bg-surfaceAlt/60">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex flex-col items-center justify-center shrink-0">
                            <span class="text-lg font-extrabold leading-none tabular">{{ $corte->fecha->format('d') }}</span>
                            <span class="text-[10px] font-bold uppercase leading-none mt-0.5">{{ $corte->fecha->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold truncate">{{ $corte->sucursal?->nombre ?? 'Todas' }}</p>
                            <p class="text-xs text-muted truncate">{{ $corte->usuario->nombre ?? '—' }} · {{ $corte->numero_ventas }} ventas</p>
                        </div>
                        <p class="font-extrabold tabular">${{ number_format($corte->total_general, 2) }}</p>
                        <svg class="w-4 h-4 text-muted shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
