@extends('layouts.app')

@section('title', 'Editar mesa')

@section('content')
<x-form-card title="Editar Mesa {{ $mesa->numero }}" :back-route="route('mesas.index')">
    <form method="POST" action="{{ route('mesas.update', $mesa) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <x-sucursal-select :sucursales="$sucursales" :seleccionada="$mesa->sucursal_id" />
        <div>
            <label class="label">Número de mesa</label>
            <input name="numero" type="number" min="1" value="{{ old('numero', $mesa->numero) }}"
                   class="input">
        </div>
        <div>
            <label class="label">Capacidad (personas)</label>
            <input name="capacidad" type="number" min="1" value="{{ old('capacidad', $mesa->capacidad) }}"
                   class="input">
        </div>
        <p class="text-xs text-muted bg-info/[0.07] border border-info/15 rounded-xl px-3.5 py-3">
            El estado de la mesa (<span class="font-semibold">{{ $mesa->estado }}</span>) lo controla la app de meseros automáticamente y no se edita aquí.
        </p>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar cambios</button>
            <a href="{{ route('mesas.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
