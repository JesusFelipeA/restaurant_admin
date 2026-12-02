@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <p class="text-sm text-muted"><span class="font-bold text-ink">{{ $productos->count() }}</span> productos registrados</p>
    <a href="{{ route('productos.create') }}" class="btn btn-primary w-full sm:w-auto">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo producto
    </a>
</div>

<div class="card overflow-hidden">
    {{-- Tabla (tablet / escritorio) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th>Categoría</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse ($productos as $producto)
                    <tr class="hover:bg-surfaceAlt/40 transition {{ ! $producto->activo ? 'opacity-50' : '' }}">
                        <td class="text-muted">{{ $producto->categoria->nombre }}</td>
                        <td class="font-semibold">
                            {{ $producto->nombre }}
                            @if ($producto->unidad_medida)
                                <span class="text-xs text-muted font-normal">({{ $producto->unidad_medida }})</span>
                            @endif
                        </td>
                        <td class="font-bold tabular">${{ number_format($producto->precio, 2) }}</td>
                        <td>
                            @if ($producto->activo)
                                <x-status-badge label="Activo" tone="green" />
                            @else
                                <x-status-badge label="Inactivo" tone="muted" />
                            @endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('productos.edit', $producto) }}" class="link-action text-primary hover:bg-primary/10">Editar</a>
                            @if ($producto->activo)
                                <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-action text-danger hover:bg-danger/10">Desactivar</button>
                                </form>
                            @else
                                <form action="{{ route('productos.activar', $producto) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="link-action text-success hover:bg-success/10">Reactivar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="!py-12 text-center text-muted">Aún no hay productos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Lista (móvil) --}}
    <ul class="md:hidden divide-y divide-surfaceAlt">
        @forelse ($productos as $producto)
            <li class="p-4 {{ ! $producto->activo ? 'bg-surfaceAlt/40' : '' }}">
                <div class="flex items-start justify-between gap-3 {{ ! $producto->activo ? 'opacity-60' : '' }}">
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold uppercase tracking-wide text-muted">{{ $producto->categoria->nombre }}</p>
                        <p class="font-semibold leading-snug">
                            {{ $producto->nombre }}
                            @if ($producto->unidad_medida)
                                <span class="text-xs text-muted font-normal">({{ $producto->unidad_medida }})</span>
                            @endif
                        </p>
                        <div class="mt-1.5">
                            @if ($producto->activo)
                                <x-status-badge label="Activo" tone="green" />
                            @else
                                <x-status-badge label="Inactivo" tone="muted" />
                            @endif
                        </div>
                    </div>
                    <p class="text-lg font-extrabold tabular text-primary whitespace-nowrap">${{ number_format($producto->precio, 2) }}</p>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('productos.edit', $producto) }}" class="btn btn-secondary">Editar</a>
                    @if ($producto->activo)
                        <form action="{{ route('productos.destroy', $producto) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn w-full bg-danger/10 text-danger hover:bg-danger/15">Desactivar</button>
                        </form>
                    @else
                        <form action="{{ route('productos.activar', $producto) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn w-full bg-success/10 text-success hover:bg-success/15">Reactivar</button>
                        </form>
                    @endif
                </div>
            </li>
        @empty
            <li class="px-5 py-12 text-center text-sm text-muted">Aún no hay productos.</li>
        @endforelse
    </ul>
</div>
@endsection
