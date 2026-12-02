@extends('layouts.app')

@section('title', 'Nueva mesa')

@section('content')
<x-form-card title="Nueva mesa" :back-route="route('mesas.index')">
    <form method="POST" action="{{ route('mesas.store') }}" class="space-y-5">
        @csrf
        <x-sucursal-select :sucursales="$sucursales" :seleccionada="$sucursalActivaId" />
        <div>
            <label class="label">Número de mesa</label>
            <input name="numero" type="number" min="1" value="{{ old('numero') }}"
                   class="input">
        </div>
        <div>
            <label class="label">Capacidad (personas)</label>
            <input name="capacidad" type="number" min="1" value="{{ old('capacidad', 4) }}"
                   class="input">
        </div>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar</button>
            <a href="{{ route('mesas.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
