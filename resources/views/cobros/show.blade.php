@extends('layouts.app')

@section('title', 'Cobrar mesa ' . $orden->mesa->numero)

@section('content')
@php
    $total = (float) $orden->total;
    $pidioCuenta = $orden->estado === 'CUENTA_SOLICITADA';
    $sugerencias = collect([$total, ceil($total / 50) * 50, ceil($total / 100) * 100, ceil($total / 500) * 500, ceil($total / 1000) * 1000])
        ->unique()->sort()->take(4)->values();
@endphp

<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('cobros.index') }}" class="w-11 h-11 rounded-xl bg-white border border-line shadow-soft flex items-center justify-center text-muted hover:text-primary hover:border-primary transition shrink-0" aria-label="Regresar">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
    <div class="min-w-0">
        <p class="text-xs font-bold uppercase tracking-[0.16em] {{ $pidioCuenta ? 'text-danger' : 'text-info' }}">
            {{ $pidioCuenta ? 'Pidió la cuenta' : 'Mesa en consumo (aún no pide la cuenta)' }}
        </p>
        <p class="text-xl sm:text-2xl font-extrabold tracking-tight truncate">Mesa {{ $orden->mesa->numero }} · {{ $orden->mesero->nombre ?? '—' }}</p>
    </div>
    @if ($orden->detalle->isNotEmpty())
        <div class="ml-auto flex items-center gap-2 shrink-0">
            <a href="{{ route('tickets.orden', $orden) }}" target="_blank" class="btn btn-secondary hidden sm:inline-flex" title="Ver la cuenta antes de imprimir">Vista previa</a>
            <button type="button" onclick="imprimirTicket('{{ route('tickets.orden', $orden) }}')" class="btn btn-secondary">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg>
                <span class="hidden sm:inline">Imprimir cuenta</span>
            </button>
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-4 sm:gap-6">
    {{-- Detalle de la cuenta --}}
    <div class="lg:col-span-3 card overflow-hidden self-start">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between">
            <h2 class="card-title">Consumo</h2>
            <span class="text-xs text-muted">Orden #{{ $orden->id }} · abierta {{ $orden->created_at?->format('H:i') }}</span>
        </div>

        @if ($orden->detalle->isEmpty())
            <p class="px-5 py-12 text-center text-sm text-muted">Esta mesa todavía no tiene productos.</p>
        @else
            <ul class="divide-y divide-surfaceAlt">
                @foreach ($orden->detalle as $detalle)
                    @php
                        $esPeso = $detalle->producto?->tipo === 'PESO';
                        $cantidad = $esPeso
                            ? rtrim(rtrim(number_format((float) $detalle->cantidad, 2), '0'), '.') . ' kg'
                            : (int) $detalle->cantidad;
                    @endphp
                    <li class="px-5 py-3 flex items-start gap-3">
                        <span class="min-w-[2.75rem] h-8 px-2 rounded-lg bg-surfaceAlt text-sm font-extrabold flex items-center justify-center tabular shrink-0">{{ $cantidad }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold leading-snug">{{ $detalle->producto->nombre ?? 'Producto eliminado' }}</p>
                            <p class="text-xs text-muted tabular">${{ number_format($detalle->precio_unitario, 2) }}{{ $esPeso ? ' / kg' : ' c/u' }}</p>
                            @if ($detalle->observaciones)
                                <p class="text-xs text-[#8a5a10] mt-0.5">Nota: {{ $detalle->observaciones }}</p>
                            @endif
                        </div>
                        <p class="font-bold tabular whitespace-nowrap">${{ number_format($detalle->subtotal, 2) }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="px-5 py-4 border-t border-line bg-surface/60 flex items-center justify-between">
            <span class="font-bold">Total</span>
            <span class="text-2xl font-extrabold tabular">${{ number_format($total, 2) }}</span>
        </div>
    </div>

    {{-- Cobro --}}
    <div class="lg:col-span-2 self-start lg:sticky lg:top-24">
        @if ($total > 0)
            <form method="POST" action="{{ route('cobros.store', $orden) }}" id="formCobro" class="card overflow-hidden">
                @csrf
                <input type="hidden" name="total_visto" value="{{ number_format($total, 2, '.', '') }}">

                <div class="relative bg-charcoal text-white px-5 py-5 overflow-hidden">
                    <div class="pointer-events-none absolute -right-10 -top-12 w-40 h-40 rounded-full bg-primary/40 blur-2xl"></div>
                    <p class="relative text-xs font-semibold uppercase tracking-[0.16em] text-white/55">Total a cobrar</p>
                    <p class="relative text-4xl font-extrabold tabular mt-1">${{ number_format($total, 2) }}</p>
                </div>

                <div class="p-5 space-y-5">
                    <div>
                        <p class="label">Método de pago</p>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach (['EFECTIVO' => 'Efectivo', 'TARJETA' => 'Tarjeta', 'TRANSFERENCIA' => 'Transferencia'] as $valor => $texto)
                                <label class="cursor-pointer">
                                    <input type="radio" name="metodo_pago" value="{{ $valor }}" class="peer sr-only" @checked(old('metodo_pago', 'EFECTIVO') === $valor)>
                                    <span class="flex h-14 items-center justify-center rounded-2xl border-2 border-line text-xs sm:text-sm font-bold transition
                                                 peer-checked:border-primary peer-checked:bg-primary/5 peer-checked:text-primary">{{ $texto }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div id="bloqueEfectivo" class="space-y-3">
                        <div>
                            <label for="montoRecibido" class="label">¿Con cuánto paga?</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg font-bold text-muted">$</span>
                                <input type="number" id="montoRecibido" name="monto_recibido" step="0.01" min="0" inputmode="decimal" value="{{ old('monto_recibido') }}"
                                       class="input !h-14 !pl-9 !text-2xl font-extrabold tabular" placeholder="0.00" autofocus>
                            </div>
                        </div>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ($sugerencias as $sugerencia)
                                <button type="button" data-monto="{{ $sugerencia }}" class="sugerencia h-11 rounded-xl bg-surfaceAlt text-sm font-bold tabular hover:bg-line">
                                    {{ $loop->first ? 'Exacto' : '$' . number_format($sugerencia, 0) }}
                                </button>
                            @endforeach
                        </div>
                        <div id="cajaCambio" class="flex items-center justify-between rounded-2xl bg-success/10 px-4 py-3">
                            <span class="font-bold text-success" id="etiquetaCambio">Cambio</span>
                            <span id="cambio" class="text-2xl font-extrabold tabular text-success">$0.00</span>
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm font-semibold text-muted cursor-pointer select-none">
                        <input type="checkbox" id="imprimirAlCobrar" class="w-5 h-5 rounded accent-primary" checked
                               onchange="localStorage.setItem('imprimirAlCobrar', this.checked ? 'si' : 'no')">
                        Imprimir ticket al registrar el pago
                    </label>
                    <script>
                        document.getElementById('imprimirAlCobrar').checked = localStorage.getItem('imprimirAlCobrar') !== 'no';
                    </script>

                    <button type="submit" class="btn btn-success w-full !min-h-[56px] !text-base">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        Registrar pago
                    </button>
                </div>
            </form>
        @else
            <div class="card p-6 text-center text-sm text-muted">No hay nada que cobrar todavía.</div>
        @endif
    </div>
</div>

@if ($total > 0)
<script>
    (function () {
        const total = {{ $total }};
        const form = document.getElementById('formCobro');
        const monto = document.getElementById('montoRecibido');
        const bloqueEfectivo = document.getElementById('bloqueEfectivo');
        const caja = document.getElementById('cajaCambio');
        const etiqueta = document.getElementById('etiquetaCambio');
        const cambio = document.getElementById('cambio');
        const dinero = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });

        function actualizar() {
            const esEfectivo = form.querySelector('[name="metodo_pago"]:checked')?.value === 'EFECTIVO';
            bloqueEfectivo.classList.toggle('hidden', !esEfectivo);
            monto.disabled = !esEfectivo;
            monto.required = esEfectivo;

            const diferencia = (parseFloat(monto.value) || 0) - total;
            const alcanza = diferencia >= -0.001;
            etiqueta.textContent = alcanza ? 'Cambio' : 'Faltan';
            cambio.textContent = dinero.format(Math.abs(alcanza ? Math.max(diferencia, 0) : diferencia));
            caja.classList.toggle('bg-success/10', alcanza);
            caja.classList.toggle('bg-danger/10', !alcanza);
            [etiqueta, cambio].forEach(el => {
                el.classList.toggle('text-success', alcanza);
                el.classList.toggle('text-danger', !alcanza);
            });
        }

        form.querySelectorAll('[name="metodo_pago"]').forEach(r => r.addEventListener('change', actualizar));
        monto.addEventListener('input', actualizar);
        document.querySelectorAll('.sugerencia').forEach(boton => boton.addEventListener('click', function () {
            monto.value = parseFloat(boton.dataset.monto).toFixed(2);
            actualizar();
        }));

        let enviado = false;
        form.addEventListener('submit', function (evento) {
            const esEfectivo = form.querySelector('[name="metodo_pago"]:checked')?.value === 'EFECTIVO';
            if (enviado || (esEfectivo && (parseFloat(monto.value) || 0) < total)) {
                evento.preventDefault();
                if (!enviado) monto.focus();
                return;
            }
            enviado = true;
        });

        actualizar();
    })();
</script>
@endif
@endsection
