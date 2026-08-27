@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Categorías</h1>
    <a href="{{ route('categorias.create') }}" class="bg-primary text-white font-semibold px-4 py-2 rounded-lg hover:bg-primaryDark">
        + Nueva categoría
    </a>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB] overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surfaceAlt text-left">
            <tr>
                <th class="px-4 py-3">Orden</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Productos</th>
                <th class="px-4 py-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorias as $categoria)
                <tr class="border-t border-[#F3EBE2]">
                    <td class="px-4 py-3">{{ $categoria->orden }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $categoria->nombre }}</td>
                    <td class="px-4 py-3">{{ $categoria->productos_count }}</td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('categorias.edit', $categoria) }}" class="text-primary font-semibold hover:underline">Editar</a>
                        <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="inline"
                              onsubmit="return confirm('¿Eliminar esta categoría?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-semibold hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
