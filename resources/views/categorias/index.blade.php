@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $categorias->count() }} categorías registradas</p>
    <a href="{{ route('categorias.create') }}"
       class="inline-flex items-center gap-1.5 bg-primary text-white font-semibold px-4 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nueva categoría
    </a>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surfaceAlt/70 text-left text-xs uppercase tracking-wide text-muted">
            <tr>
                <th class="px-5 py-3 font-semibold w-20">Orden</th>
                <th class="px-5 py-3 font-semibold">Nombre</th>
                <th class="px-5 py-3 font-semibold">Productos</th>
                <th class="px-5 py-3 font-semibold text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3EBE2]">
            @forelse ($categorias as $categoria)
                <tr class="hover:bg-surfaceAlt/40 transition">
                    <td class="px-5 py-3.5 text-muted">{{ $categoria->orden }}</td>
                    <td class="px-5 py-3.5 font-semibold">{{ $categoria->nombre }}</td>
                    <td class="px-5 py-3.5">
                        <x-status-badge :label="$categoria->productos_count . ' productos'" tone="muted" />
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-4">
                        <a href="{{ route('categorias.edit', $categoria) }}" class="text-primary font-semibold hover:underline">Editar</a>
                        <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="inline"
                              onsubmit="return confirm('¿Eliminar esta categoría?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[#B23A2E] font-semibold hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-10 text-center text-muted">Aún no hay categorías.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
