@extends('layouts.app')

@section('title', 'Nueva mesa')

@section('content')
<x-form-card title="Nueva mesa" :back-route="route('mesas.index')">
    <form method="POST" action="{{ route('mesas.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1.5">Número de mesa</label>
            <input name="numero" type="number" min="1" value="{{ old('numero') }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Capacidad (personas)</label>
            <input name="capacidad" type="number" min="1" value="{{ old('capacidad', 4) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">Guardar</button>
            <a href="{{ route('mesas.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E4D8CB] font-semibold text-sm hover:bg-surfaceAlt transition">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
