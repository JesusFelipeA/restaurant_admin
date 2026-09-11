@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $productos->count() }} productos registrados</p>
    <a href="{{ route('productos.create') }}"
       class="inline-flex items-center gap-1.5 bg-primary text-white font-semibold px-4 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo producto
    </a>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surfaceAlt/70 text-left text-xs uppercase tracking-wide text-muted">
            <tr>
                <th class="px-5 py-3 font-semibold">Categoría</th>
                <th class="px-5 py-3 font-semibold">Nombre</th>
                <th class="px-5 py-3 font-semibold">Precio</th>
                <th class="px-5 py-3 font-semibold">Estado</th>
                <th class="px-5 py-3 font-semibold text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3EBE2]">
            @forelse ($productos as $producto)
                <tr class="hover:bg-surfaceAlt/40 transition {{ ! $producto->activo ? 'opacity-50' : '' }}">
                    <td class="px-5 py-3.5 text-muted">{{ $producto->categoria->nombre }}</td>
                    <td class="px-5 py-3.5 font-semibold">
                        {{ $producto->nombre }}
                        @if ($producto->unidad_medida)
                            <span class="text-xs text-muted font-normal">({{ $producto->unidad_medida }})</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 font-medium">${{ number_format($producto->precio, 2) }}</td>
                    <td class="px-5 py-3.5">
                        @if ($producto->activo)
                            <x-status-badge label="Activo" tone="green" />
                        @else
                            <x-status-badge label="Inactivo" tone="muted" />
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-4">
                        <a href="{{ route('productos.edit', $producto) }}" class="text-primary font-semibold hover:underline">Editar</a>
                        @if ($producto->activo)
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[#B23A2E] font-semibold hover:underline">Desactivar</button>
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
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-muted">Aún no hay productos.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
