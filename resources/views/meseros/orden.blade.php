@extends('layouts.mesero')

@section('title', 'Mesa ' . $orden->mesa->numero)
@section('back', route('meseros.mesas'))
@section('main-class', 'pb-40 lg:pb-10')

@section('content')
@php
    $estadosOrden = [
        'ABIERTA' => ['label' => 'Abierta', 'chip' => 'bg-info/10 text-info'],
        'EN_CONSUMO' => ['label' => 'En consumo', 'chip' => 'bg-info/10 text-info'],
        'CUENTA_SOLICITADA' => ['label' => 'Pidió la cuenta', 'chip' => 'bg-danger/10 text-danger'],
    ];
    $estadoOrden = $estadosOrden[$orden->estado] ?? $estadosOrden['ABIERTA'];
    $numeroProductos = $orden->detalle->count();
    $vistaInicial = request('vista') === 'cuenta' ? 'cuenta' : 'menu';

    $formatearCantidad = function ($detalle): string {
        if ($detalle->producto?->tipo === 'PESO') {
            return rtrim(rtrim(number_format((float) $detalle->cantidad, 2), '0'), '.') . ' kg';
        }

        return (string) (int) $detalle->cantidad;
    };

    $productosJs = $categorias->flatMap(fn ($categoria) => $categoria->productos->map(fn ($producto) => [
        'id' => $producto->id,
        'nombre' => $producto->nombre,
        'precio' => (float) $producto->precio,
        'peso' => $producto->tipo === 'PESO',
        'categoria' => $categoria->id,
    ]))->values();
@endphp

{{-- Encabezado de la orden --}}
<div class="flex items-center justify-between gap-3 mb-4">
    <div class="min-w-0">
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $estadoOrden['chip'] }}">{{ $estadoOrden['label'] }}</span>
        <p class="text-xs text-muted mt-1 truncate">
            Orden #{{ $orden->id }} · {{ $orden->mesero->nombre ?? '—' }} · {{ $orden->created_at?->format('H:i') }}
        </p>
    </div>
    <div class="text-right shrink-0">
        <p class="text-[11px] font-semibold text-muted">Total</p>
        <p class="text-2xl font-extrabold tabular">${{ number_format($orden->total, 2) }}</p>
    </div>
</div>

{{-- Pestañas (solo móvil / tablet) --}}
<div class="lg:hidden grid grid-cols-2 gap-1 rounded-2xl bg-surfaceAlt p-1 mb-4">
    <button type="button" data-tab="menu" class="tab-orden h-11 rounded-xl text-sm font-bold transition">Menú</button>
    <button type="button" data-tab="cuenta" class="tab-orden h-11 rounded-xl text-sm font-bold transition">
        Cuenta <span class="ml-1 inline-flex min-w-[1.5rem] h-6 px-1.5 items-center justify-center rounded-full bg-ink/80 text-white text-xs">{{ $numeroProductos }}</span>
        <span id="tabPendientes" class="hidden ml-1 h-6 px-2 items-center justify-center rounded-full bg-primary text-white text-xs animate-pulse"></span>
    </button>
</div>

<div class="lg:grid lg:grid-cols-5 lg:gap-6">

    {{-- ===================================================== --}}
    {{-- MENÚ --}}
    {{-- ===================================================== --}}
    <section id="panel-menu" class="panel-orden lg:col-span-3 lg:block">
        <div class="relative mb-3">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-4.3-4.3M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Z"/></svg>
            <input type="search" id="buscarProducto" placeholder="Buscar producto…" autocomplete="off" class="input !pl-11 !h-12 !text-base">
        </div>

        <div class="flex gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 mb-4">
            <button type="button" data-categoria="todas" class="chip-categoria shrink-0 h-10 px-4 rounded-full border text-sm font-semibold whitespace-nowrap">Todo</button>
            @foreach ($categorias as $categoria)
                <button type="button" data-categoria="{{ $categoria->id }}" class="chip-categoria shrink-0 h-10 px-4 rounded-full border text-sm font-semibold whitespace-nowrap first-letter:uppercase">
                    {{ mb_convert_case($categoria->nombre, MB_CASE_TITLE) }}
                </button>
            @endforeach
        </div>

        @foreach ($categorias as $categoria)
            <div class="bloque-categoria mb-5" data-categoria="{{ $categoria->id }}">
                <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-muted mb-2">{{ $categoria->nombre }}</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach ($categoria->productos as $producto)
                        <button type="button" data-producto="{{ $producto->id }}" data-nombre="{{ mb_strtolower($producto->nombre) }}"
                                class="producto-item relative text-left rounded-2xl bg-white border border-line shadow-soft p-3.5 min-h-[92px] flex flex-col justify-between active:scale-[0.97] active:bg-primary/5 transition">
                            <span class="font-semibold text-sm leading-snug pr-6">{{ $producto->nombre }}</span>
                            <span class="mt-2 flex items-end justify-between gap-1">
                                <span class="font-extrabold tabular text-primary">${{ number_format($producto->precio, 2) }}</span>
                                @if ($producto->tipo === 'PESO')
                                    <span class="text-[10px] font-bold uppercase rounded-md bg-warning/10 text-warning px-1.5 py-0.5">por kg</span>
                                @endif
                            </span>
                            <span data-contador="{{ $producto->id }}" class="hidden absolute top-2.5 right-2.5 min-w-[1.5rem] h-6 px-1.5 rounded-full bg-primary text-white text-xs font-bold items-center justify-center tabular"></span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endforeach

        <p id="menuVacio" class="hidden text-center text-sm text-muted py-10">No se encontraron productos.</p>
    </section>

    {{-- ===================================================== --}}
    {{-- CUENTA --}}
    {{-- ===================================================== --}}
    <section id="panel-cuenta" class="panel-orden lg:col-span-2 lg:block">
        <div class="lg:sticky lg:top-20 space-y-4">

        {{-- Productos seleccionados que todavía no se envían a la cuenta --}}
        <div id="pendientesCuenta" class="hidden rounded-2xl bg-white border-2 border-primary/40 shadow-card overflow-hidden">
            <div class="px-4 py-3 bg-primary/[0.06] border-b border-primary/20 flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-primary">Por agregar</h2>
                    <p class="text-xs text-muted">Aún no están en la cuenta. Toca “Agregar a la cuenta”.</p>
                </div>
                <span id="pendientesConteo" class="min-w-[1.75rem] h-7 px-2 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center tabular">0</span>
            </div>
            <ul id="listaPendientes" class="divide-y divide-surfaceAlt max-h-[45vh] overflow-y-auto"></ul>
            <div class="px-4 py-3 border-t border-line space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-muted">Suma a la cuenta</span>
                    <span id="pendientesTotal" class="text-lg font-extrabold tabular">$0.00</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="vaciarBandeja()" class="btn btn-secondary">Vaciar</button>
                    <button type="button" onclick="enviarBandeja()" class="btn btn-primary col-span-2 !min-h-[52px]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Agregar a la cuenta
                    </button>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-line shadow-soft overflow-hidden">
            <div class="px-4 py-3.5 border-b border-line flex items-center justify-between">
                <h2 class="font-bold">Cuenta de la mesa {{ $orden->mesa->numero }}</h2>
                <span class="text-xs font-semibold text-muted">{{ $numeroProductos }} {{ $numeroProductos === 1 ? 'producto' : 'productos' }}</span>
            </div>

            @if ($orden->detalle->isEmpty())
                <div class="px-6 py-10 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-surfaceAlt text-muted flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12a1 1 0 0 1 1 1v19l-3-2-2 2-2-2-2 2-2-2-3 2V3a1 1 0 0 1 1-1Z"/></svg>
                    </div>
                    <p class="font-semibold">Aún no hay productos</p>
                    <p class="text-sm text-muted mt-1">Agrégalos desde el menú.</p>
                </div>
            @else
                <ul class="divide-y divide-surfaceAlt">
                    @foreach ($orden->detalle as $detalle)
                        @php $esPeso = $detalle->producto?->tipo === 'PESO'; @endphp
                        <li class="px-4 py-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-semibold leading-snug">{{ $detalle->producto->nombre ?? 'Producto eliminado' }}</p>
                                    <p class="text-xs text-muted tabular">${{ number_format($detalle->precio_unitario, 2) }}{{ $esPeso ? ' / kg' : ' c/u' }}</p>
                                    @if ($detalle->observaciones)
                                        <p class="mt-1 inline-flex items-center gap-1 rounded-lg bg-accent/15 text-[#8a5a10] px-2 py-0.5 text-xs font-semibold">
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg>
                                            {{ $detalle->observaciones }}
                                        </p>
                                    @endif
                                </div>
                                <p class="font-extrabold tabular whitespace-nowrap">${{ number_format($detalle->subtotal, 2) }}</p>
                            </div>

                            <div class="mt-2.5 flex items-center justify-between gap-2">
                                @if ($esPeso)
                                    <form method="POST" action="{{ route('meseros.ordenes.productos.update', [$orden, $detalle]) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="cantidad" value="{{ (float) $detalle->cantidad }}" step="0.05" min="0.05" inputmode="decimal"
                                               class="input !w-24 !min-h-[40px] !py-1.5 !text-base text-center tabular" aria-label="Kilos">
                                        <span class="text-sm text-muted">kg</span>
                                        <button type="submit" class="h-10 px-3 rounded-xl bg-surfaceAlt text-sm font-bold">Guardar</button>
                                    </form>
                                @else
                                    <div class="flex items-center rounded-xl border border-line overflow-hidden">
                                        <form method="POST" action="{{ route('meseros.ordenes.productos.update', [$orden, $detalle]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="cantidad" value="{{ max(1, (int) $detalle->cantidad - 1) }}">
                                            <button type="submit" @disabled((int) $detalle->cantidad <= 1) class="w-11 h-10 flex items-center justify-center text-lg font-bold disabled:opacity-30" aria-label="Quitar uno">−</button>
                                        </form>
                                        <span class="w-10 text-center font-extrabold tabular">{{ $formatearCantidad($detalle) }}</span>
                                        <form method="POST" action="{{ route('meseros.ordenes.productos.update', [$orden, $detalle]) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="cantidad" value="{{ (int) $detalle->cantidad + 1 }}">
                                            <button type="submit" class="w-11 h-10 flex items-center justify-center text-lg font-bold" aria-label="Agregar uno">+</button>
                                        </form>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('meseros.ordenes.productos.destroy', [$orden, $detalle]) }}"
                                      onsubmit="return confirm('¿Quitar {{ addslashes($detalle->producto->nombre ?? 'este producto') }} de la orden?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="h-10 px-3 rounded-xl text-sm font-semibold text-danger hover:bg-danger/5 flex items-center gap-1.5">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m2 0-.87 13.14A2 2 0 0 1 15.14 21H8.86a2 2 0 0 1-1.99-1.86L6 6"/></svg>
                                        Quitar
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="px-4 py-4 border-t border-line bg-surface/60 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="font-bold">Total</span>
                    <span class="text-2xl font-extrabold tabular">${{ number_format($orden->total, 2) }}</span>
                </div>

                @if ($numeroProductos > 0)
                    @if ($orden->estado === 'CUENTA_SOLICITADA')
                        <div class="flex items-center gap-3 rounded-2xl bg-danger/10 text-danger px-4 py-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-danger animate-pulse shrink-0"></span>
                            <div>
                                <p class="font-bold text-sm">Esperando cobro en caja</p>
                                <p class="text-xs opacity-80">Si piden algo más, agrégalo y vuelve a pedir la cuenta.</p>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('meseros.ordenes.cuenta', $orden) }}"
                              onsubmit="return confirm('¿Enviar la cuenta de la mesa {{ $orden->mesa->numero }} a caja?');">
                            @csrf
                            <button type="submit" class="btn btn-primary w-full !min-h-[52px] !text-base">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h12a1 1 0 0 1 1 1v19l-3-2-2 2-2-2-2 2-2-2-3 2V3a1 1 0 0 1 1-1Zm3 6h6m-6 4h6"/></svg>
                                Pedir cuenta
                            </button>
                        </form>
                    @endif
                @else
                    <form method="POST" action="{{ route('meseros.ordenes.cancelar', $orden) }}" onsubmit="return confirm('¿Cancelar la orden y dejar libre la mesa {{ $orden->mesa->numero }}?');">
                        @csrf
                        <button type="submit" class="btn w-full bg-danger/10 text-danger hover:bg-danger/15">Cancelar orden y liberar mesa</button>
                    </form>
                @endif
            </div>
        </div>
        </div>
    </section>
</div>

{{-- ===================================================== --}}
{{-- BARRA INFERIOR (móvil) --}}
{{-- ===================================================== --}}
<div class="fixed inset-x-0 bottom-0 z-30 bg-white/95 backdrop-blur border-t border-line shadow-[0_-8px_24px_-12px_rgba(35,26,22,0.25)] pb-[env(safe-area-inset-bottom)] lg:hidden" id="barraInferior">
    <div class="max-w-6xl mx-auto px-4 py-3">
        <div id="botonBandeja" class="hidden gap-2">
            <button type="button" onclick="abrirHoja('hojaBandeja')" class="btn btn-secondary !min-h-[56px] shrink-0" aria-label="Revisar productos por agregar">
                <span id="bandejaConteo" class="min-w-[1.75rem] h-7 px-2 rounded-full bg-primary text-white flex items-center justify-center tabular">0</span>
                Revisar
            </button>
            <button type="button" onclick="enviarBandeja()" class="btn btn-primary flex-1 !min-h-[56px] !text-base justify-between">
                <span class="whitespace-nowrap">Agregar<span class="hidden min-[400px]:inline"> a la cuenta</span></span>
                <span id="bandejaTotal" class="tabular whitespace-nowrap">$0.00</span>
            </button>
        </div>
        <div id="resumenCuenta" class="flex items-center gap-3">
            <div class="flex-1">
                <p class="text-[11px] font-semibold text-muted">Total de la mesa</p>
                <p class="text-xl font-extrabold tabular leading-tight">${{ number_format($orden->total, 2) }}</p>
            </div>
            @if ($numeroProductos > 0 && $orden->estado === 'CUENTA_SOLICITADA')
                <span class="inline-flex items-center gap-2 rounded-xl bg-danger/10 text-danger px-3 h-[52px] text-sm font-bold">
                    <span class="w-2 h-2 rounded-full bg-danger animate-pulse"></span>
                    Esperando cobro
                </span>
            @elseif ($numeroProductos > 0)
                <form method="POST" action="{{ route('meseros.ordenes.cuenta', $orden) }}"
                      onsubmit="return confirm('¿Enviar la cuenta de la mesa {{ $orden->mesa->numero }} a caja?');">
                    @csrf
                    <button type="submit" class="btn btn-primary !min-h-[52px] px-5">Pedir cuenta</button>
                </form>
            @else
                <button type="button" onclick="cambiarTab('menu')" class="btn btn-secondary !min-h-[52px]">Ver menú</button>
            @endif
        </div>
    </div>
</div>


{{-- ===================================================== --}}
{{-- HOJA: BANDEJA DE PRODUCTOS POR AGREGAR --}}
{{-- ===================================================== --}}
<div id="hojaBandeja" class="hoja fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-charcoal/60 backdrop-blur-sm" onclick="cerrarHoja('hojaBandeja')"></div>
    <div class="absolute inset-x-0 bottom-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg
                bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl max-h-[88vh] flex flex-col">
        <div class="px-5 pt-4 pb-3 border-b border-line">
            <div class="sm:hidden mx-auto mb-3 h-1.5 w-12 rounded-full bg-line"></div>
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-extrabold">Por agregar a la mesa {{ $orden->mesa->numero }}</h3>
                <button type="button" onclick="cerrarHoja('hojaBandeja')" class="w-10 h-10 rounded-xl bg-surfaceAlt flex items-center justify-center" aria-label="Cerrar">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </div>

        <ul id="listaBandeja" class="flex-1 overflow-y-auto divide-y divide-surfaceAlt"></ul>

        <form method="POST" action="{{ route('meseros.ordenes.productos.store', $orden) }}" id="formBandeja" class="px-5 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))] border-t border-line space-y-3">
            @csrf
            <div id="camposBandeja"></div>
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-muted">Suma a la cuenta</span>
                <span id="bandejaTotalHoja" class="text-xl font-extrabold tabular">$0.00</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="vaciarBandeja()" class="btn btn-secondary">Vaciar</button>
                <button type="submit" class="btn btn-primary col-span-2 !min-h-[52px] !text-base">Agregar a la orden</button>
            </div>
        </form>
    </div>
</div>

{{-- ===================================================== --}}
{{-- HOJA: CANTIDAD POR PESO --}}
{{-- ===================================================== --}}
<div id="hojaPeso" class="hoja fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-charcoal/60 backdrop-blur-sm" onclick="cerrarHoja('hojaPeso')"></div>
    <div class="absolute inset-x-0 bottom-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-sm
                bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl p-5 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
        <div class="sm:hidden mx-auto mb-3 h-1.5 w-12 rounded-full bg-line"></div>
        <p class="text-xs font-bold uppercase tracking-[0.14em] text-muted">¿Cuánto?</p>
        <h3 id="pesoNombre" class="text-lg font-extrabold"></h3>
        <p id="pesoPrecio" class="text-sm text-muted tabular"></p>

        <div class="grid grid-cols-4 gap-2 mt-4">
            @foreach ([['0.25', '¼ kg'], ['0.5', '½ kg'], ['0.75', '¾ kg'], ['1', '1 kg']] as [$kilos, $texto])
                <button type="button" onclick="agregarPeso({{ $kilos }})" class="h-14 rounded-2xl border-2 border-line font-extrabold active:bg-primary active:text-white active:border-primary transition">{{ $texto }}</button>
            @endforeach
        </div>
        <div class="flex gap-2 mt-3">
            <div class="relative flex-1">
                <input type="number" id="pesoPersonalizado" step="0.05" min="0.05" inputmode="decimal" placeholder="Otra cantidad" class="input !h-12 !text-base !pr-10">
                <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-sm text-muted">kg</span>
            </div>
            <button type="button" onclick="agregarPeso(parseFloat(document.getElementById('pesoPersonalizado').value))" class="btn btn-primary !h-12">Agregar</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const PRODUCTOS = @json($productosJs);
    const CLAVE_BANDEJA = 'bandeja-orden-{{ $orden->id }}';
    const dinero = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' });
    const porId = Object.fromEntries(PRODUCTOS.map(p => [p.id, p]));

    // ---------- Pestañas ----------
    function cambiarTab(tab) {
        document.querySelectorAll('.panel-orden').forEach(panel => {
            panel.classList.toggle('hidden', panel.id !== 'panel-' + tab);
        });
        document.querySelectorAll('.tab-orden').forEach(boton => {
            const activo = boton.dataset.tab === tab;
            boton.classList.toggle('bg-white', activo);
            boton.classList.toggle('shadow-soft', activo);
            boton.classList.toggle('text-ink', activo);
            boton.classList.toggle('text-muted', !activo);
        });
        window.scrollTo({ top: 0 });
    }
    document.querySelectorAll('.tab-orden').forEach(b => b.addEventListener('click', () => cambiarTab(b.dataset.tab)));
    cambiarTab('{{ $vistaInicial }}');

    // ---------- Hojas (modales inferiores) ----------
    function abrirHoja(id) {
        if (id === 'hojaBandeja') pintarBandeja();
        document.getElementById(id)?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function cerrarHoja(id) {
        document.getElementById(id)?.classList.add('hidden');
        if (!document.querySelector('.hoja:not(.hidden)')) document.body.classList.remove('overflow-hidden');
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') document.querySelectorAll('.hoja').forEach(h => cerrarHoja(h.id));
    });

    // ---------- Búsqueda y categorías ----------
    const buscador = document.getElementById('buscarProducto');
    let categoriaActiva = 'todas';
    function filtrarMenu() {
        const texto = buscador.value.trim().toLowerCase();
        let visibles = 0;
        document.querySelectorAll('.bloque-categoria').forEach(bloque => {
            const coincideCategoria = categoriaActiva === 'todas' || bloque.dataset.categoria === categoriaActiva;
            let enBloque = 0;
            bloque.querySelectorAll('.producto-item').forEach(item => {
                const mostrar = coincideCategoria && (!texto || item.dataset.nombre.includes(texto));
                item.classList.toggle('hidden', !mostrar);
                if (mostrar) enBloque++;
            });
            bloque.classList.toggle('hidden', enBloque === 0);
            visibles += enBloque;
        });
        document.getElementById('menuVacio').classList.toggle('hidden', visibles > 0);
        document.querySelectorAll('.chip-categoria').forEach(chip => {
            const activo = chip.dataset.categoria === categoriaActiva;
            chip.classList.toggle('bg-charcoal', activo);
            chip.classList.toggle('text-white', activo);
            chip.classList.toggle('border-charcoal', activo);
            chip.classList.toggle('bg-white', !activo);
            chip.classList.toggle('text-muted', !activo);
            chip.classList.toggle('border-line', !activo);
        });
    }
    buscador.addEventListener('input', filtrarMenu);
    document.querySelectorAll('.chip-categoria').forEach(chip => chip.addEventListener('click', () => {
        categoriaActiva = chip.dataset.categoria;
        filtrarMenu();
    }));
    filtrarMenu();

    // ---------- Bandeja de productos por agregar ----------
    // Se guarda en sessionStorage para no perderla si la página se recarga.
    let bandeja = JSON.parse(sessionStorage.getItem(CLAVE_BANDEJA) || '[]').filter(i => porId[i.id]);
    let productoPeso = null;

    function guardarBandeja() {
        sessionStorage.setItem(CLAVE_BANDEJA, JSON.stringify(bandeja));
        actualizarResumenBandeja();
    }

    function agregarABandeja(id, cantidad) {
        const producto = porId[id];
        const existente = !producto.peso && bandeja.find(i => i.id === id && !i.nota);
        if (existente) {
            existente.cantidad += cantidad;
        } else {
            bandeja.push({ uid: Date.now() + Math.random(), id, cantidad, nota: '' });
        }
        guardarBandeja();
        pintarBandeja();
        if (navigator.vibrate) navigator.vibrate(15);
    }

    function enviarBandeja() {
        if (bandeja.length === 0) return;
        document.getElementById('formBandeja').requestSubmit();
    }

    function totalBandeja() {
        return bandeja.reduce((suma, i) => suma + porId[i.id].precio * i.cantidad, 0);
    }

    function actualizarResumenBandeja() {
        const piezas = bandeja.length;
        const total = dinero.format(totalBandeja());
        const barra = document.getElementById('botonBandeja');
        barra.classList.toggle('hidden', piezas === 0);
        barra.classList.toggle('flex', piezas > 0);
        document.getElementById('resumenCuenta').classList.toggle('hidden', piezas > 0);
        document.getElementById('bandejaConteo').textContent = piezas;
        document.getElementById('bandejaTotal').textContent = total;
        document.getElementById('bandejaTotalHoja').textContent = total;

        document.getElementById('pendientesCuenta').classList.toggle('hidden', piezas === 0);
        document.getElementById('pendientesConteo').textContent = piezas;
        document.getElementById('pendientesTotal').textContent = total;

        const tab = document.getElementById('tabPendientes');
        tab.textContent = '+' + piezas + ' por agregar';
        tab.classList.toggle('hidden', piezas === 0);
        tab.classList.toggle('inline-flex', piezas > 0);

        document.querySelectorAll('[data-contador]').forEach(c => {
            const id = Number(c.dataset.contador);
            const cantidad = bandeja.filter(i => i.id === id).reduce((s, i) => s + (porId[id].peso ? 1 : i.cantidad), 0);
            c.textContent = cantidad;
            c.classList.toggle('hidden', cantidad === 0);
            c.classList.toggle('flex', cantidad > 0);
        });
    }

    function formatearCantidad(item) {
        return porId[item.id].peso ? (Math.round(item.cantidad * 100) / 100) + ' kg' : item.cantidad;
    }

    // Dibuja la bandeja en la hoja "Revisar" y en la sección "Por agregar" del apartado Cuenta.
    function pintarBandeja() {
        pintarLista(document.getElementById('listaBandeja'));
        pintarLista(document.getElementById('listaPendientes'));
        actualizarResumenBandeja();
    }

    function pintarLista(lista) {
        lista.innerHTML = '';
        if (bandeja.length === 0) {
            lista.innerHTML = '<li class="px-5 py-10 text-center text-sm text-muted">No hay productos por agregar.</li>';
        }
        bandeja.forEach(item => {
            const producto = porId[item.id];
            const li = document.createElement('li');
            li.className = 'px-5 py-3';
            li.innerHTML = `
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-semibold leading-snug"></p>
                        <p class="text-xs text-muted tabular">${dinero.format(producto.precio)}${producto.peso ? ' / kg' : ' c/u'}</p>
                    </div>
                    <p class="font-extrabold tabular">${dinero.format(producto.precio * item.cantidad)}</p>
                </div>
                <div class="mt-2 flex items-center gap-2">
                    <div class="flex items-center rounded-xl border border-line overflow-hidden shrink-0">
                        <button type="button" data-accion="menos" class="w-11 h-10 text-lg font-bold">−</button>
                        <span class="min-w-[3rem] px-1 text-center font-extrabold tabular">${formatearCantidad(item)}</span>
                        <button type="button" data-accion="mas" class="w-11 h-10 text-lg font-bold">+</button>
                    </div>
                    <input type="text" maxlength="255" placeholder="Nota (ej. sin cebolla)" class="input !min-h-[40px] !py-2 flex-1" data-accion="nota">
                </div>`;
            li.querySelector('p').textContent = producto.nombre;
            const nota = li.querySelector('[data-accion="nota"]');
            nota.value = item.nota;
            nota.dataset.uid = item.uid;
            nota.addEventListener('input', () => {
                item.nota = nota.value;
                // Mantiene igual la nota en la otra lista sin redibujar (para no perder el foco).
                document.querySelectorAll('[data-accion="nota"]').forEach(otra => {
                    if (otra !== nota && otra.dataset.uid === String(item.uid)) otra.value = nota.value;
                });
                guardarBandeja();
            });
            const paso = producto.peso ? 0.25 : 1;
            li.querySelector('[data-accion="menos"]').addEventListener('click', () => {
                item.cantidad = Math.round((item.cantidad - paso) * 100) / 100;
                if (item.cantidad <= 0) bandeja = bandeja.filter(i => i !== item);
                guardarBandeja();
                pintarBandeja();
            });
            li.querySelector('[data-accion="mas"]').addEventListener('click', () => {
                item.cantidad = Math.round((item.cantidad + paso) * 100) / 100;
                guardarBandeja();
                pintarBandeja();
            });
            lista.appendChild(li);
        });
    }

    function vaciarBandeja() {
        if (bandeja.length > 0 && !confirm('¿Quitar todos los productos por agregar?')) return;
        bandeja = [];
        guardarBandeja();
        pintarBandeja();
        cerrarHoja('hojaBandeja');
    }

    document.querySelectorAll('.producto-item').forEach(boton => boton.addEventListener('click', () => {
        const producto = porId[Number(boton.dataset.producto)];
        if (producto.peso) {
            productoPeso = producto;
            document.getElementById('pesoNombre').textContent = producto.nombre;
            document.getElementById('pesoPrecio').textContent = dinero.format(producto.precio) + ' por kg';
            document.getElementById('pesoPersonalizado').value = '';
            abrirHoja('hojaPeso');
            return;
        }
        agregarABandeja(producto.id, 1);
    }));

    function agregarPeso(kilos) {
        if (!productoPeso || !(kilos > 0)) return;
        agregarABandeja(productoPeso.id, Math.round(kilos * 100) / 100);
        cerrarHoja('hojaPeso');
    }

    document.getElementById('formBandeja').addEventListener('submit', function (evento) {
        if (bandeja.length === 0) {
            evento.preventDefault();
            return;
        }
        const campos = document.getElementById('camposBandeja');
        campos.innerHTML = '';
        bandeja.forEach((item, indice) => {
            [['producto_id', item.id], ['cantidad', item.cantidad], ['observaciones', item.nota.trim()]].forEach(([nombre, valor]) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `items[${indice}][${nombre}]`;
                input.value = valor;
                campos.appendChild(input);
            });
        });
        sessionStorage.removeItem(CLAVE_BANDEJA);
    });

    pintarBandeja();

</script>
@endpush
