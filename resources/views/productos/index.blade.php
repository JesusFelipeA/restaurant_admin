@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Productos</h1>
    <a href="{{ route('productos.create') }}" class="bg-primary text-white font-semibold px-4 py-2 rounded-lg hover:bg-primaryDark">
        + Nuevo producto
    </a>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB] overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surfaceAlt text-left">
            <tr>
                <th class="px-4 py-3">Categoría</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Precio</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr class="border-t border-[#F3EBE2] {{ ! $producto->activo ? 'opacity-50' : '' }}">
                    <td class="px-4 py-3">{{ $producto->categoria->nombre }}</td>
                    <td class="px-4 py-3 font-semibold">
                        {{ $producto->nombre }}
                        @if ($producto->unidad_medida)
                            <span class="text-xs text-[#6B5D53]">({{ $producto->unidad_medida }})</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">${{ number_format($producto->precio, 2) }}</td>
                    <td class="px-4 py-3">
                        @if ($producto->activo)
                            <span class="text-xs font-semibold text-[#2F7D4F] bg-[#2F7D4F]/10 px-2 py-1 rounded-full">Activo</span>
                        @else
                            <span class="text-xs font-semibold text-[#6B5D53] bg-black/5 px-2 py-1 rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('productos.edit', $producto) }}" class="text-primary font-semibold hover:underline">Editar</a>
                        @if ($producto->activo)
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Desactivar</button>
                            </form>
                        @else
                            <form action="{{ route('productos.activar', $producto) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-[#2F7D4F] font-semibold hover:underline">Reactivar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
