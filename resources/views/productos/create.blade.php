@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nuevo producto</h1>

<form method="POST" action="{{ route('productos.store') }}" class="bg-white rounded-2xl border border-[#E4D8CB] p-6 max-w-lg space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-semibold mb-1">Categoría</label>
        <select name="categoria_id" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Nombre</label>
        <input name="nombre" value="{{ old('nombre') }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Precio (MXN)</label>
        <input name="precio" type="number" step="0.01" min="0" value="{{ old('precio') }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Tipo</label>
        <select name="tipo" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
            <option value="UNIDAD" @selected(old('tipo', 'UNIDAD') === 'UNIDAD')>Unidad</option>
            <option value="PESO" @selected(old('tipo') === 'PESO')>Peso</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Unidad de medida (opcional, ej. "1 kg")</label>
        <input name="unidad_medida" value="{{ old('unidad_medida') }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div class="flex gap-3">
        <button type="submit" class="bg-primary text-white font-semibold px-5 py-2 rounded-lg hover:bg-primaryDark">Guardar</button>
        <a href="{{ route('productos.index') }}" class="px-5 py-2 rounded-lg border border-[#E4D8CB] font-semibold">Cancelar</a>
    </div>
</form>
@endsection
