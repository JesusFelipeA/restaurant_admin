@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <p class="text-sm text-muted"><span class="font-bold text-ink">{{ $categorias->count() }}</span> categorías registradas</p>
    <a href="{{ route('categorias.create') }}" class="btn btn-primary w-full sm:w-auto">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nueva categoría
    </a>
</div>

<div class="card overflow-hidden">
    {{-- Tabla (tablet / escritorio) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th class="w-24">Orden</th>
                    <th>Nombre</th>
                    <th>Productos</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse ($categorias as $categoria)
                    <tr class="hover:bg-surfaceAlt/40 transition">
                        <td>
                            <span class="inline-flex w-8 h-8 rounded-lg bg-surfaceAlt text-muted font-bold items-center justify-center tabular">{{ $categoria->orden }}</span>
                        </td>
                        <td class="font-semibold">{{ $categoria->nombre }}</td>
                        <td><x-status-badge :label="$categoria->productos_count . ' productos'" tone="muted" /></td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('categorias.edit', $categoria) }}" class="link-action text-primary hover:bg-primary/10">Editar</a>
                            <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" class="inline"
                                  onsubmit="return confirm('¿Eliminar esta categoría?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-action text-danger hover:bg-danger/10">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="!py-12 text-center text-muted">Aún no hay categorías.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Lista (móvil) --}}
    <ul class="md:hidden divide-y divide-surfaceAlt">
        @forelse ($categorias as $categoria)
            <li class="p-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-surfaceAlt text-muted font-bold flex items-center justify-center tabular shrink-0">{{ $categoria->orden }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold truncate">{{ $categoria->nombre }}</p>
                        <p class="text-xs text-muted">{{ $categoria->productos_count }} productos</p>
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-secondary">Editar</a>
                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar esta categoría?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn w-full bg-danger/10 text-danger hover:bg-danger/15">Eliminar</button>
                    </form>
                </div>
            </li>
        @empty
            <li class="px-5 py-12 text-center text-sm text-muted">Aún no hay categorías.</li>
        @endforelse
    </ul>
</div>
@endsection
