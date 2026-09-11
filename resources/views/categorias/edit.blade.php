@extends('layouts.app')

@section('title', 'Editar categoría')

@section('content')
<x-form-card title="Editar categoría" :back-route="route('categorias.index')">
    <form method="POST" action="{{ route('categorias.update', $categoria) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold mb-1.5">Nombre</label>
            <input name="nombre" value="{{ old('nombre', $categoria->nombre) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Orden</label>
            <input name="orden" type="number" min="0" value="{{ old('orden', $categoria->orden) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">Guardar cambios</button>
            <a href="{{ route('categorias.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E4D8CB] font-semibold text-sm hover:bg-surfaceAlt transition">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
