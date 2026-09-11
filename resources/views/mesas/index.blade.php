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
'bg' => 'bg-green-50',
'text' => 'text-green-700',
'border' => 'border-l-green-600',
'dot' => 'bg-green-500',
],
'OCUPADA' => [
'label' => 'Ocupada',
'bg' => 'bg-blue-50',
'text' => 'text-blue-700',
'border' => 'border-l-blue-600',
'dot' => 'bg-blue-500',
],
'CUENTA_SOLICITADA' => [
'label' => 'Cuenta solicitada',
'bg' => 'bg-red-50',
'text' => 'text-red-700',
'border' => 'border-l-red-600',
'dot' => 'bg-red-500',
],
'PAGADA' => [
'label' => 'Pagada',
'bg' => 'bg-stone-100',
'text' => 'text-stone-700',
'border' => 'border-l-stone-500',
'dot' => 'bg-stone-500',
],
];
@endphp


{{-- ========================================================= --}}
{{-- HEADER --}}
{{-- ========================================================= --}}

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

    <div>
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-2xl bg-[#6B2819] text-white flex items-center justify-center shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
            </div>

            <div>
                <h1 class="text-2xl font-extrabold text-[#3A160F]">
                    Mesas
                </h1>

                <p class="text-sm text-[#806F64]">
                    Administración y estado de las mesas
                </p>
            </div>
        </div>
    </div>


    {{-- BOTÓN NUEVA MESA --}}
    <button
        type="button"
        onclick="openModal('modalNuevaMesa')"
        class="inline-flex items-center justify-center gap-2
               bg-[#6B2819] hover:bg-[#4E1C13]
               text-white font-bold
               px-5 py-3 rounded-xl
               shadow-md hover:shadow-lg
               transition-all duration-200">

        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 4v16m8-8H4" />
        </svg>

        Nueva mesa
    </button>

</div>


{{-- ========================================================= --}}
{{-- RESUMEN --}}
{{-- ========================================================= --}}

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">

    {{-- TOTAL --}}
    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-[#806F64]">Total</p>
                <p class="text-3xl font-extrabold text-[#3A160F] mt-1">
                    {{ $totalMesas }}
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-[#F5EDE7] text-[#6B2819] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
            </div>
        </div>
    </div>


    {{-- DISPONIBLES --}}
    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-[#806F64]">Disponibles</p>
                <p class="text-3xl font-extrabold text-green-700 mt-1">
                    {{ $disponibles }}
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>
            </div>
        </div>
    </div>


    {{-- OCUPADAS --}}
    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-[#806F64]">Ocupadas</p>
                <p class="text-3xl font-extrabold text-blue-700 mt-1">
                    {{ $ocupadas }}
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 2" />
                </svg>
            </div>
        </div>
    </div>


    {{-- CUENTAS --}}
    <div class="bg-white rounded-2xl border border-[#E4D8CB] p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-[#806F64]">Por cobrar</p>
                <p class="text-3xl font-extrabold text-red-700 mt-1">
                    {{ $cuentas }}
                </p>
            </div>

            <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2
                             3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2" />
                </svg>
            </div>
        </div>
    </div>

</div>


{{-- ========================================================= --}}
{{-- TARJETAS DE MESAS --}}
{{-- ========================================================= --}}

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

    @forelse ($mesas as $mesa)

    @php
    $cfg = $estadoConfig[$mesa->estado] ?? $estadoConfig['DISPONIBLE'];
    @endphp


    <div class="bg-white rounded-2xl border border-[#E4D8CB]
                    border-l-4 {{ $cfg['border'] }}
                    shadow-sm hover:shadow-xl
                    transition-all duration-200
                    overflow-hidden">

        {{-- CABECERA --}}
        <div class="p-5">

            <div class="flex items-start justify-between">

                <div>
                    <p class="text-xs uppercase tracking-wider text-[#9A887C] font-bold">
                        Mesa
                    </p>

                    <h2 class="text-3xl font-black text-[#3A160F]">
                        {{ $mesa->numero }}
                    </h2>
                </div>


                {{-- ESTADO --}}
                <div class="flex items-center gap-2
                                px-3 py-1.5 rounded-full
                                {{ $cfg['bg'] }} {{ $cfg['text'] }}
                                text-xs font-bold">

                    <span class="w-2 h-2 rounded-full {{ $cfg['dot'] }}"></span>

                    {{ $cfg['label'] }}

                </div>

            </div>


            <div class="mt-4 flex items-center gap-2 text-sm text-[#806F64]">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857
                                 M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
                                 M7 20H2v-2a3 3 0 015.356-1.857
                                 M7 20v-2c0-.656.126-1.283.356-1.857
                                 M12 12a4 4 0 100-8 4 4 0 000 8z" />
                </svg>

                {{ $mesa->capacidad }} personas

            </div>

        </div>


        {{-- ACCIONES --}}
        <div class="border-t border-[#EFE6DE] bg-[#FCFAF8] px-5 py-3">

            <div class="flex items-center gap-4">

                {{-- VER --}}
                <button
                    type="button"
                    onclick="openModal('modalVerMesa{{ $mesa->id }}')"
                    class="flex items-center gap-1.5 text-sm
                               font-semibold text-[#6B2819]
                               hover:text-[#3A160F] transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 12a3 3 0 11-6 0
                                     3 3 0 016 0z" />
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5
                                     12 5c4.477 0 8.268 2.943 9.542 7
                                     C20.268 16.057 16.477 19 12 19
                                     c-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>

                    Ver
                </button>


                {{-- EDITAR --}}
                <button
                    type="button"
                    onclick="openModal('modalEditarMesa{{ $mesa->id }}')"
                    class="flex items-center gap-1.5 text-sm
                               font-semibold text-blue-700
                               hover:text-blue-900 transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11
                                     a2 2 0 002 2h11a2 2 0 002-2v-5
                                     M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1
                                     1-1 4 1 9.5-9.5z" />
                    </svg>

                    Editar
                </button>


                {{-- ELIMINAR --}}
                @if ($mesa->estado === 'DISPONIBLE')

                <button
                    type="button"
                    onclick="openModal('modalEliminarMesa{{ $mesa->id }}')"
                    class="flex items-center gap-1.5 text-sm
                                   font-semibold text-red-600
                                   hover:text-red-800 transition">

                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 7l-.867 12.142
                                         A2 2 0 0116.138 21H7.862
                                         a2 2 0 01-1.995-1.858L5 7
                                         m5 4v6m4-6v6
                                         M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3
                                         m-9 0h14" />
                    </svg>

                    Eliminar
                </button>

                @endif

            </div>

        </div>

    </div>


    {{-- ================================================= --}}
    {{-- MODAL VER --}}
    {{-- ================================================= --}}

    <div id="modalVerMesa{{ $mesa->id }}"
        class="fixed inset-0 z-50 hidden">

        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
            onclick="closeModal('modalVerMesa{{ $mesa->id }}')"></div>

        <div class="relative min-h-screen flex items-center justify-center p-4">

            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-[#6B2819] text-white px-6 py-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-white/70">
                                Información
                            </p>

                            <h3 class="text-2xl font-extrabold">
                                Mesa {{ $mesa->numero }}
                            </h3>
                        </div>

                        <button
                            type="button"
                            onclick="closeModal('modalVerMesa{{ $mesa->id }}')"
                            class="w-9 h-9 rounded-full
                                       bg-white/10 hover:bg-white/20
                                       flex items-center justify-center">

                            ✕

                        </button>

                    </div>

                </div>


                {{-- CONTENIDO --}}
                <div class="p-6">

                    <div class="space-y-4">

                        <div class="flex items-center justify-between p-4 bg-[#FCFAF8] rounded-2xl">
                            <span class="text-sm text-[#806F64]">
                                Número
                            </span>

                            <span class="font-bold text-[#3A160F]">
                                Mesa {{ $mesa->numero }}
                            </span>
                        </div>


                        <div class="flex items-center justify-between p-4 bg-[#FCFAF8] rounded-2xl">
                            <span class="text-sm text-[#806F64]">
                                Capacidad
                            </span>

                            <span class="font-bold text-[#3A160F]">
                                {{ $mesa->capacidad }} personas
                            </span>
                        </div>


                        <div class="flex items-center justify-between p-4 bg-[#FCFAF8] rounded-2xl">
                            <span class="text-sm text-[#806F64]">
                                Estado
                            </span>

                            <span class="px-3 py-1.5 rounded-full
                                             {{ $cfg['bg'] }}
                                             {{ $cfg['text'] }}
                                             text-xs font-bold">

                                {{ $cfg['label'] }}

                            </span>
                        </div>

                    </div>


                    <button
                        type="button"
                        onclick="closeModal('modalVerMesa{{ $mesa->id }}')"
                        class="w-full mt-6 py-3 rounded-xl
                                   bg-[#F1E8E1]
                                   text-[#6B2819]
                                   font-bold hover:bg-[#E6D9CF]
                                   transition">

                        Cerrar

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- ================================================= --}}
    {{-- MODAL EDITAR --}}
    {{-- ================================================= --}}

    <div id="modalEditarMesa{{ $mesa->id }}"
        class="fixed inset-0 z-50 hidden">

        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
            onclick="closeModal('modalEditarMesa{{ $mesa->id }}')"></div>

        <div class="relative min-h-screen flex items-center justify-center p-4">

            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl">

                <div class="px-6 py-5 border-b border-[#EDE3DB]">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-[#806F64]">
                                Administración
                            </p>

                            <h3 class="text-xl font-extrabold text-[#3A160F]">
                                Editar mesa {{ $mesa->numero }}
                            </h3>
                        </div>

                        <button
                            type="button"
                            onclick="closeModal('modalEditarMesa{{ $mesa->id }}')"
                            class="w-9 h-9 rounded-full
                                       bg-[#F5EDE7]
                                       text-[#6B2819]
                                       hover:bg-[#E9DDD4]">

                            ✕

                        </button>

                    </div>

                </div>


                <form
                    action="{{ route('mesas.update', $mesa) }}"
                    method="POST"
                    class="p-6">

                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-bold text-[#3A160F] mb-2">
                                Número de mesa
                            </label>

                            <input
                                type="number"
                                name="numero"
                                value="{{ $mesa->numero }}"
                                min="1"
                                required
                                class="w-full rounded-xl
                       border border-[#DCCFC5]
                       px-4 py-3
                       focus:ring-2 focus:ring-[#8B3A24]
                       focus:border-[#8B3A24]
                       outline-none">
                        </div>


                        <div>
                            <label class="block text-sm font-bold text-[#3A160F] mb-2">
                                Capacidad
                            </label>

                            <input
                                type="number"
                                name="capacidad"
                                value="{{ $mesa->capacidad }}"
                                min="1"
                                max="50"
                                required
                                class="w-full rounded-xl
                       border border-[#DCCFC5]
                       px-4 py-3
                       focus:ring-2 focus:ring-[#8B3A24]
                       focus:border-[#8B3A24]
                       outline-none">
                        </div>

                    </div>


                    <div class="flex gap-3 mt-7">

                        <button
                            type="button"
                            onclick="closeModal('modalEditarMesa{{ $mesa->id }}')"
                            class="flex-1 py-3 rounded-xl
                   bg-[#F1E8E1]
                   text-[#6B2819]
                   font-bold">

                            Cancelar

                        </button>

                        <button
                            type="submit"
                            class="flex-1 py-3 rounded-xl
                   bg-[#6B2819]
                   hover:bg-[#4E1C13]
                   text-white font-bold">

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

    <div id="modalEliminarMesa{{ $mesa->id }}"
        class="fixed inset-0 z-50 hidden">

        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
            onclick="closeModal('modalEliminarMesa{{ $mesa->id }}')"></div>

        <div class="relative min-h-screen flex items-center justify-center p-4">

            <div class="bg-white w-full max-w-sm rounded-3xl shadow-2xl p-6">

                <div class="flex justify-center mb-4">

                    <div class="w-14 h-14 rounded-full
                                        bg-red-50 text-red-600
                                        flex items-center justify-center">

                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 9v2m0 4h.01
                                             M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94
                                             a2 2 0 001.71-3L13.71 3.86
                                             a2 2 0 00-3.42 0z" />
                        </svg>

                    </div>

                </div>


                <div class="text-center">

                    <h3 class="text-xl font-extrabold text-[#3A160F]">
                        ¿Eliminar mesa {{ $mesa->numero }}?
                    </h3>

                    <p class="text-sm text-[#806F64] mt-2">
                        Esta acción no se puede deshacer.
                    </p>

                </div>


                <form
                    action="{{ route('mesas.destroy', $mesa) }}"
                    method="POST"
                    class="flex gap-3 mt-7">

                    @csrf
                    @method('DELETE')

                    <button
                        type="button"
                        onclick="closeModal('modalEliminarMesa{{ $mesa->id }}')"
                        class="flex-1 py-3 rounded-xl
                                       bg-[#F1E8E1]
                                       text-[#6B2819]
                                       font-bold">

                        Cancelar

                    </button>

                    <button
                        type="submit"
                        class="flex-1 py-3 rounded-xl
                                       bg-red-600 hover:bg-red-700
                                       text-white font-bold">

                        Sí, eliminar

                    </button>

                </form>

            </div>

        </div>

    </div>

    @endif

    @empty

    <div class="col-span-full">

        <div class="bg-white rounded-3xl border border-[#E4D8CB]
                        p-12 text-center">

            <div class="w-16 h-16 mx-auto rounded-2xl
                            bg-[#F5EDE7]
                            text-[#6B2819]
                            flex items-center justify-center">

                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>

            </div>

            <h3 class="mt-5 text-lg font-extrabold text-[#3A160F]">
                No hay mesas registradas
            </h3>

            <p class="mt-1 text-sm text-[#806F64]">
                Comienza agregando la primera mesa.
            </p>

            <button
                type="button"
                onclick="openModal('modalNuevaMesa')"
                class="mt-5 px-5 py-3 rounded-xl
                           bg-[#6B2819] hover:bg-[#4E1C13]
                           text-white font-bold">

                + Nueva mesa

            </button>

        </div>

    </div>

    @endforelse

</div>


{{-- ========================================================= --}}
{{-- MODAL NUEVA MESA --}}
{{-- ========================================================= --}}

<div id="modalNuevaMesa"
    class="fixed inset-0 z-50 hidden">

    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"
        onclick="closeModal('modalNuevaMesa')"></div>


    <div class="relative min-h-screen flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl">

            {{-- HEADER --}}
            <div class="bg-[#6B2819] text-white px-6 py-5 rounded-t-3xl">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-white/70">
                            Administración
                        </p>

                        <h3 class="text-2xl font-extrabold">
                            Nueva mesa
                        </h3>
                    </div>


                    <button
                        type="button"
                        onclick="closeModal('modalNuevaMesa')"
                        class="w-9 h-9 rounded-full
                               bg-white/10 hover:bg-white/20
                               flex items-center justify-center">

                        ✕

                    </button>

                </div>

            </div>


            {{-- FORMULARIO --}}
            <form
                action="{{ route('mesas.store') }}"
                method="POST"
                class="p-6">

                @csrf

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-bold text-[#3A160F] mb-2">
                            Número de mesa
                        </label>

                        <input
                            type="number"
                            name="numero"
                            min="1"
                            required
                            placeholder="Ej. 15"
                            class="w-full rounded-xl
                       border border-[#DCCFC5]
                       px-4 py-3
                       focus:ring-2 focus:ring-[#8B3A24]
                       focus:border-[#8B3A24]
                       outline-none">
                    </div>


                    <div>
                        <label class="block text-sm font-bold text-[#3A160F] mb-2">
                            Capacidad
                        </label>

                        <input
                            type="number"
                            name="capacidad"
                            min="1"
                            max="50"
                            required
                            placeholder="Ej. 4"
                            class="w-full rounded-xl
                       border border-[#DCCFC5]
                       px-4 py-3
                       focus:ring-2 focus:ring-[#8B3A24]
                       focus:border-[#8B3A24]
                       outline-none">
                    </div>

                </div>


                <div class="flex gap-3 mt-7">

                    <button
                        type="button"
                        onclick="closeModal('modalNuevaMesa')"
                        class="flex-1 py-3 rounded-xl
                   bg-[#F1E8E1]
                   text-[#6B2819]
                   font-bold">

                        Cancelar

                    </button>

                    <button
                        type="submit"
                        class="flex-1 py-3 rounded-xl
                   bg-[#6B2819]
                   hover:bg-[#4E1C13]
                   text-white font-bold">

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
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            document.querySelectorAll('[id^="modal"]').forEach(function(modal) {

                modal.classList.add('hidden');

            });

            document.body.classList.remove('overflow-hidden');
        }

    });
</script>

@endsection
