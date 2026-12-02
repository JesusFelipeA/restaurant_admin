@extends('layouts.app')

@section('title', 'Mesas')

@section('content')

@php
    $totalMesas = $mesas->count();
    $disponibles = $mesas->where('estado', 'DISPONIBLE')->count();
    $ocupadas = $mesas->where('estado', 'OCUPADA')->count();
    $cuentas = $mesas->where('estado', 'CUENTA_SOLICITADA')->count();
    $pagadas = $mesas->where('estado', 'PAGADA')->count();

    $estadoConfig = [
        'DISPONIBLE' => [
            'label' => 'Disponible',
            'chip' => 'bg-success/10 text-success ring-success/20',
            'band' => 'bg-success',
            'tile' => 'bg-success/[0.06] text-success',
            'dot' => 'bg-success',
        ],
        'OCUPADA' => [
            'label' => 'Ocupada',
            'chip' => 'bg-info/10 text-info ring-info/20',
            'band' => 'bg-info',
            'tile' => 'bg-info/[0.07] text-info',
            'dot' => 'bg-info',
        ],
        'CUENTA_SOLICITADA' => [
            'label' => 'Cuenta solicitada',
            'chip' => 'bg-danger/10 text-danger ring-danger/20',
            'band' => 'bg-danger',
            'tile' => 'bg-danger/[0.07] text-danger',
            'dot' => 'bg-danger animate-pulse',
        ],
        'PAGADA' => [
            'label' => 'Pagada',
            'chip' => 'bg-black/5 text-muted ring-black/10',
            'band' => 'bg-muted',
            'tile' => 'bg-surfaceAlt text-muted',
            'dot' => 'bg-muted',
        ],
    ];

    $inputClase = 'input !py-3 !text-base';
@endphp


{{-- ========================================================= --}}
{{-- ENCABEZADO --}}
{{-- ========================================================= --}}

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <p class="text-sm text-muted">Administración y estado de las mesas en tiempo real.</p>

    <button type="button" onclick="openModal('modalNuevaMesa')" class="btn btn-primary w-full sm:w-auto">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nueva mesa
    </button>
</div>


{{-- ========================================================= --}}
{{-- RESUMEN --}}
{{-- ========================================================= --}}

@php
    $resumen = [
        ['label' => 'Total', 'valor' => $totalMesas, 'text' => 'text-ink', 'bg' => 'bg-ink/5', 'icon' => 'M3 5h18M3 12h18M3 19h18M8 5v14'],
        ['label' => 'Disponibles', 'valor' => $disponibles, 'text' => 'text-success', 'bg' => 'bg-success/10', 'icon' => 'M5 13l4 4L19 7'],
        ['label' => 'Ocupadas', 'valor' => $ocupadas, 'text' => 'text-info', 'bg' => 'bg-info/10', 'icon' => 'M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['label' => 'Por cobrar', 'valor' => $cuentas, 'text' => 'text-danger', 'bg' => 'bg-danger/10', 'icon' => 'M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8V6m0 12v-2'],
    ];
@endphp

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
    @foreach ($resumen as $item)
        <div class="card p-4 sm:p-5 flex items-center justify-between gap-3">
            <div>
                <p class="text-xs sm:text-sm font-semibold text-muted">{{ $item['label'] }}</p>
                <p class="text-2xl sm:text-3xl font-extrabold tabular mt-0.5 {{ $item['text'] }}">{{ $item['valor'] }}</p>
            </div>
            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl {{ $item['bg'] }} {{ $item['text'] }} flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
            </div>
        </div>
    @endforeach
</div>

{{-- Leyenda --}}
<div class="flex gap-2 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 mb-5">
    @foreach ($estadoConfig as $cfgLeyenda)
        <span class="inline-flex items-center gap-2 whitespace-nowrap rounded-full bg-white border border-line px-3 py-1.5 text-xs font-semibold text-muted">
            <span class="w-2 h-2 rounded-full {{ $cfgLeyenda['band'] }}"></span>
            {{ $cfgLeyenda['label'] }}
        </span>
    @endforeach
</div>


{{-- ========================================================= --}}
{{-- TARJETAS DE MESAS --}}
{{-- ========================================================= --}}

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-5 gap-3 sm:gap-4">

    @forelse ($mesas as $mesa)

        @php
            $cfg = $estadoConfig[$mesa->estado] ?? $estadoConfig['DISPONIBLE'];
        @endphp

        <div class="card overflow-hidden flex flex-col hover:shadow-card hover:-translate-y-0.5 transition-all duration-200">
            <div class="h-1.5 {{ $cfg['band'] }}"></div>

            {{-- CABECERA --}}
            <button type="button" onclick="openModal('modalVerMesa{{ $mesa->id }}')" class="text-left p-4 sm:p-5 flex-1 focus:outline-none focus-visible:bg-surfaceAlt/50">
                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl {{ $cfg['tile'] }} flex flex-col items-center justify-center">
                    <span class="text-[9px] font-bold uppercase tracking-wider opacity-70 leading-none">Mesa</span>
                    <span class="text-2xl sm:text-3xl font-black leading-none mt-0.5 tabular">{{ $mesa->numero }}</span>
                </div>

                <div class="mt-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full ring-1 ring-inset text-[11px] sm:text-xs font-bold {{ $cfg['chip'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}"></span>
                    {{ $cfg['label'] }}
                </div>
                <p class="mt-2 flex items-center gap-1.5 text-xs text-muted">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20v-1a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 9v-1a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    {{ $mesa->capacidad }} personas
                </p>
                @if ($sucursalActivaId === null)
                    <p class="mt-1 text-xs font-semibold text-ink truncate">{{ $mesa->sucursal?->nombre ?? 'Sin sucursal' }}</p>
                @endif
            </button>

            {{-- ACCIONES --}}
            <div class="border-t border-line bg-surface/60 grid {{ $mesa->estado === 'DISPONIBLE' ? 'grid-cols-3' : 'grid-cols-2' }} divide-x divide-line">
                <button type="button" onclick="openModal('modalVerMesa{{ $mesa->id }}')"
                        class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 py-2.5 min-h-[48px] text-xs sm:text-sm font-semibold text-primary hover:bg-primary/[0.06] transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                    Ver
                </button>

                <button type="button" onclick="openModal('modalEditarMesa{{ $mesa->id }}')"
                        class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 py-2.5 min-h-[48px] text-xs sm:text-sm font-semibold text-info hover:bg-info/[0.06] transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z"/></svg>
                    Editar
                </button>

                @if ($mesa->estado === 'DISPONIBLE')
                    <button type="button" onclick="openModal('modalEliminarMesa{{ $mesa->id }}')"
                            class="flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-1.5 py-2.5 min-h-[48px] text-xs sm:text-sm font-semibold text-danger hover:bg-danger/[0.06] transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m2 0-.87 13.14A2 2 0 0 1 15.14 21H8.86a2 2 0 0 1-1.99-1.86L6 6m4 5v6m4-6v6"/></svg>
                        Eliminar
                    </button>
                @endif
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- MODAL VER --}}
        {{-- ================================================= --}}

        <div id="modalVerMesa{{ $mesa->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-charcoal/60 backdrop-blur-sm" onclick="closeModal('modalVerMesa{{ $mesa->id }}')"></div>

            <div class="relative min-h-full flex items-end sm:items-center justify-center sm:p-4">
                <div class="bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-3xl shadow-2xl overflow-hidden">
                    <div class="relative bg-charcoal text-white px-6 pt-5 pb-6 overflow-hidden">
                        <div class="pointer-events-none absolute -right-10 -top-12 w-40 h-40 rounded-full bg-primary/40 blur-2xl"></div>
                        <div class="sm:hidden mx-auto mb-4 h-1.5 w-12 rounded-full bg-white/25"></div>
                        <div class="relative flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/55">Información</p>
                                <h3 class="text-2xl font-extrabold">Mesa {{ $mesa->numero }}</h3>
                            </div>
                            <button type="button" onclick="closeModal('modalVerMesa{{ $mesa->id }}')"
                                    class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center" aria-label="Cerrar">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
                        <dl class="divide-y divide-line rounded-2xl border border-line">
                            <div class="flex items-center justify-between px-4 py-3.5">
                                <dt class="text-sm text-muted">Número</dt>
                                <dd class="font-bold">Mesa {{ $mesa->numero }}</dd>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3.5">
                                <dt class="text-sm text-muted">Sucursal</dt>
                                <dd class="font-bold">{{ $mesa->sucursal?->nombre ?? 'Sin sucursal' }}</dd>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3.5">
                                <dt class="text-sm text-muted">Capacidad</dt>
                                <dd class="font-bold">{{ $mesa->capacidad }} personas</dd>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3.5">
                                <dt class="text-sm text-muted">Estado</dt>
                                <dd>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full ring-1 ring-inset text-xs font-bold {{ $cfg['chip'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $cfg['dot'] }}"></span>
                                        {{ $cfg['label'] }}
                                    </span>
                                </dd>
                            </div>
                        </dl>

                        <button type="button" onclick="closeModal('modalVerMesa{{ $mesa->id }}')" class="btn btn-secondary w-full mt-6 !py-3">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- MODAL EDITAR --}}
        {{-- ================================================= --}}

        <div id="modalEditarMesa{{ $mesa->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-charcoal/60 backdrop-blur-sm" onclick="closeModal('modalEditarMesa{{ $mesa->id }}')"></div>

            <div class="relative min-h-full flex items-end sm:items-center justify-center sm:p-4">
                <div class="bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-3xl shadow-2xl overflow-hidden">
                    <div class="px-6 pt-5 pb-5 border-b border-line">
                        <div class="sm:hidden mx-auto mb-4 h-1.5 w-12 rounded-full bg-line"></div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Administración</p>
                                <h3 class="text-xl font-extrabold">Editar mesa {{ $mesa->numero }}</h3>
                            </div>
                            <button type="button" onclick="closeModal('modalEditarMesa{{ $mesa->id }}')"
                                    class="w-10 h-10 rounded-xl bg-surfaceAlt text-ink hover:bg-line flex items-center justify-center" aria-label="Cerrar">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('mesas.update', $mesa) }}" method="POST" class="p-6 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
                        @csrf
                        @method('PUT')

                        <x-sucursal-select :sucursales="$sucursales" :seleccionada="$mesa->sucursal_id" :input-clase="$inputClase" class="mb-4" />

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="label">Número de mesa</label>
                                <input type="number" name="numero" value="{{ $mesa->numero }}" min="1" required inputmode="numeric" class="{{ $inputClase }}">
                            </div>
                            <div>
                                <label class="label">Capacidad</label>
                                <input type="number" name="capacidad" value="{{ $mesa->capacidad }}" min="1" max="50" required inputmode="numeric" class="{{ $inputClase }}">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-7">
                            <button type="button" onclick="closeModal('modalEditarMesa{{ $mesa->id }}')" class="btn btn-secondary !py-3">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary !py-3">
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        {{-- ================================================= --}}
        {{-- MODAL ELIMINAR --}}
        {{-- ================================================= --}}

        @if ($mesa->estado === 'DISPONIBLE')
            <div id="modalEliminarMesa{{ $mesa->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
                <div class="absolute inset-0 bg-charcoal/60 backdrop-blur-sm" onclick="closeModal('modalEliminarMesa{{ $mesa->id }}')"></div>

                <div class="relative min-h-full flex items-end sm:items-center justify-center sm:p-4">
                    <div class="bg-white w-full sm:max-w-sm rounded-t-3xl sm:rounded-3xl shadow-2xl p-6 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
                        <div class="sm:hidden mx-auto -mt-1 mb-5 h-1.5 w-12 rounded-full bg-line"></div>

                        <div class="w-14 h-14 mx-auto rounded-2xl bg-danger/10 text-danger flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
                        </div>

                        <div class="text-center">
                            <h3 class="text-xl font-extrabold">¿Eliminar mesa {{ $mesa->numero }}?</h3>
                            <p class="text-sm text-muted mt-2">Esta acción no se puede deshacer.</p>
                        </div>

                        <form action="{{ route('mesas.destroy', $mesa) }}" method="POST" class="grid grid-cols-2 gap-3 mt-7">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="closeModal('modalEliminarMesa{{ $mesa->id }}')" class="btn btn-secondary !py-3">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-danger !py-3">
                                Sí, eliminar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    @empty

        <div class="col-span-full">
            <div class="card p-10 sm:p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                    <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h18M3 12h18M3 19h18M8 5v14"/></svg>
                </div>
                <h3 class="mt-5 text-lg font-extrabold">No hay mesas registradas</h3>
                <p class="mt-1 text-sm text-muted">Comienza agregando la primera mesa.</p>
                <button type="button" onclick="openModal('modalNuevaMesa')" class="btn btn-primary mt-5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    Nueva mesa
                </button>
            </div>
        </div>

    @endforelse

</div>


{{-- ========================================================= --}}
{{-- MODAL NUEVA MESA --}}
{{-- ========================================================= --}}

<div id="modalNuevaMesa" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="absolute inset-0 bg-charcoal/60 backdrop-blur-sm" onclick="closeModal('modalNuevaMesa')"></div>

    <div class="relative min-h-full flex items-end sm:items-center justify-center sm:p-4">
        <div class="bg-white w-full sm:max-w-md rounded-t-3xl sm:rounded-3xl shadow-2xl overflow-hidden">
            <div class="relative bg-charcoal text-white px-6 pt-5 pb-6 overflow-hidden">
                <div class="pointer-events-none absolute -right-10 -top-12 w-40 h-40 rounded-full bg-primary/40 blur-2xl"></div>
                <div class="sm:hidden mx-auto mb-4 h-1.5 w-12 rounded-full bg-white/25"></div>
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/55">Administración</p>
                        <h3 class="text-2xl font-extrabold">Nueva mesa</h3>
                    </div>
                    <button type="button" onclick="closeModal('modalNuevaMesa')"
                            class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center" aria-label="Cerrar">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>

            <form action="{{ route('mesas.store') }}" method="POST" class="p-6 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
                @csrf

                <x-sucursal-select :sucursales="$sucursales" :seleccionada="$sucursalActivaId" :input-clase="$inputClase" class="mb-4" />

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label">Número de mesa</label>
                        <input type="number" name="numero" min="1" required placeholder="Ej. 15" inputmode="numeric" class="{{ $inputClase }}">
                    </div>
                    <div>
                        <label class="label">Capacidad</label>
                        <input type="number" name="capacidad" min="1" max="50" required placeholder="Ej. 4" inputmode="numeric" class="{{ $inputClase }}">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="closeModal('modalNuevaMesa')" class="btn btn-secondary !py-3">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary !py-3">
                        Crear mesa
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- ========================================================= --}}
{{-- JAVASCRIPT DE MODALES --}}
{{-- ========================================================= --}}

<script>
    function openModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add('hidden');

        document.body.classList.remove('overflow-hidden');
    }

    // Cerrar con tecla ESC
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('[id^="modal"]').forEach(function (modal) {
                modal.classList.add('hidden');
            });

            document.body.classList.remove('overflow-hidden');
        }
    });
</script>

@endsection
