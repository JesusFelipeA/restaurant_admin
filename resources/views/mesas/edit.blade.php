@extends('layouts.app')

@section('title', 'Editar mesa')

@section('content')
<x-form-card title="Editar Mesa {{ $mesa->numero }}" :back-route="route('mesas.index')">
    <form method="POST" action="{{ route('mesas.update', $mesa) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold mb-1.5">Número de mesa</label>
            <input name="numero" type="number" min="1" value="{{ old('numero', $mesa->numero) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Capacidad (personas)</label>
            <input name="capacidad" type="number" min="1" value="{{ old('capacidad', $mesa->capacidad) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <p class="text-xs text-muted bg-surfaceAlt/70 rounded-xl px-3.5 py-2.5">
            El estado de la mesa (<span class="font-semibold">{{ $mesa->estado }}</span>) lo controla la app de meseros automáticamente y no se edita aquí.
        </p>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">Guardar cambios</button>
            <a href="{{ route('mesas.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E4D8CB] font-semibold text-sm hover:bg-surfaceAlt transition">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
