@extends('layouts.app')

@section('title', 'Editar categoría')

@section('content')
<h1 class="text-2xl font-bold mb-6">Editar categoría</h1>

<form method="POST" action="{{ route('categorias.update', $categoria) }}" class="bg-white rounded-2xl border border-[#E4D8CB] p-6 max-w-lg space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-sm font-semibold mb-1">Nombre</label>
        <input name="nombre" value="{{ old('nombre', $categoria->nombre) }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Orden</label>
        <input name="orden" type="number" min="0" value="{{ old('orden', $categoria->orden) }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div class="flex gap-3">
        <button type="submit" class="bg-primary text-white font-semibold px-5 py-2 rounded-lg hover:bg-primaryDark">Guardar cambios</button>
        <a href="{{ route('categorias.index') }}" class="px-5 py-2 rounded-lg border border-[#E4D8CB] font-semibold">Cancelar</a>
    </div>
</form>
@endsection
