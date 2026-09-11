@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
<x-form-card title="Editar producto" :back-route="route('productos.index')">
    <form method="POST" action="{{ route('productos.update', $producto) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold mb-1.5">Categoría</label>
            <select name="categoria_id" class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Nombre</label>
            <input name="nombre" value="{{ old('nombre', $producto->nombre) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Precio (MXN)</label>
            <input name="precio" type="number" step="0.01" min="0" value="{{ old('precio', $producto->precio) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Tipo</label>
            <select name="tipo" class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
                <option value="UNIDAD" @selected(old('tipo', $producto->tipo) === 'UNIDAD')>Unidad</option>
                <option value="PESO" @selected(old('tipo', $producto->tipo) === 'PESO')>Peso</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Unidad de medida (opcional, ej. "1 kg")</label>
            <input name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $producto->activo)) class="rounded border-[#E4D8CB] text-primary focus:ring-primary/40">
            Producto activo (visible en la app de meseros)
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">Guardar cambios</button>
            <a href="{{ route('productos.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E4D8CB] font-semibold text-sm hover:bg-surfaceAlt transition">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
