@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
<x-form-card title="Nuevo producto" :back-route="route('productos.index')">
    <form method="POST" action="{{ route('productos.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label">Categoría</label>
            <select name="categoria_id" class="input">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label">Nombre</label>
            <input name="nombre" value="{{ old('nombre') }}"
                   class="input">
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Precio (MXN)</label>
            <input name="precio" type="number" step="0.01" min="0" value="{{ old('precio') }}"
                   class="input">
        </div>
        <div>
            <label class="label">Tipo</label>
            <select name="tipo" class="input">
                <option value="UNIDAD" @selected(old('tipo', 'UNIDAD') === 'UNIDAD')>Unidad</option>
                <option value="PESO" @selected(old('tipo') === 'PESO')>Peso</option>
            </select>
        </div>
        </div>
        <div>
            <label class="label">Unidad de medida (opcional, ej. "1 kg")</label>
            <input name="unidad_medida" value="{{ old('unidad_medida') }}"
                   class="input">
        </div>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar</button>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
