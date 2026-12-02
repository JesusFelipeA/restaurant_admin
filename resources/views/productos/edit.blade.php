@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
<x-form-card title="Editar producto" :back-route="route('productos.index')">
    <form method="POST" action="{{ route('productos.update', $producto) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="label">Categoría</label>
            <select name="categoria_id" class="input">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Nombre</label>
            <input name="nombre" value="{{ old('nombre', $producto->nombre) }}"
                   class="input">
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Precio (MXN)</label>
            <input name="precio" type="number" step="0.01" min="0" value="{{ old('precio', $producto->precio) }}"
                   class="input">
        </div>
        <div>
            <label class="label">Tipo</label>
            <select name="tipo" class="input">
                <option value="UNIDAD" @selected(old('tipo', $producto->tipo) === 'UNIDAD')>Unidad</option>
                <option value="PESO" @selected(old('tipo', $producto->tipo) === 'PESO')>Peso</option>
            </select>
        </div>
        </div>
        <div>
            <label class="label">Unidad de medida (opcional, ej. "1 kg")</label>
            <input name="unidad_medida" value="{{ old('unidad_medida', $producto->unidad_medida) }}"
                   class="input">
        </div>
        <label class="flex items-start gap-3 rounded-xl border border-line bg-surfaceAlt/40 p-3.5 text-sm font-semibold cursor-pointer hover:bg-surfaceAlt/70 transition">
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $producto->activo)) class="mt-0.5 w-5 h-5 shrink-0 rounded accent-[#B23B1E] cursor-pointer">
            Producto activo (visible en la app de meseros)
        </label>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar cambios</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
