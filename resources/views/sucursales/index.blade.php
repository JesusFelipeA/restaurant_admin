@extends('layouts.app')

@section('title', 'Sucursales')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <p class="text-sm text-muted"><span class="font-bold text-ink">{{ $sucursales->count() }}</span> sucursales registradas</p>
    <a href="{{ route('sucursales.create') }}" class="btn btn-primary w-full sm:w-auto">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nueva sucursal
    </a>
</div>

<div class="card overflow-hidden">
    {{-- Tabla (tablet / escritorio) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Mesas</th>
                    <th>Personal</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse ($sucursales as $sucursal)
                    <tr class="hover:bg-surfaceAlt/40 transition {{ $sucursal->activa ? '' : 'opacity-50' }}">
                        <td class="font-semibold">{{ $sucursal->nombre }}</td>
                        <td class="text-muted">{{ $sucursal->direccion ?: '—' }}</td>
                        <td class="text-muted tabular">{{ $sucursal->telefono ?: '—' }}</td>
                        <td><x-status-badge :label="$sucursal->mesas_count . ' mesas'" tone="muted" /></td>
                        <td><x-status-badge :label="$sucursal->usuarios_count . ' usuarios'" tone="muted" /></td>
                        <td>
                            @if ($sucursal->activa)
                                <x-status-badge label="Activa" tone="green" />
                            @else
                                <x-status-badge label="Inactiva" tone="muted" />
                            @endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('sucursales.edit', $sucursal) }}" class="link-action text-primary hover:bg-primary/10">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="!py-12 text-center text-muted">Aún no hay sucursales.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Lista (móvil) --}}
    <ul class="md:hidden divide-y divide-surfaceAlt">
        @forelse ($sucursales as $sucursal)
            <li class="p-4 {{ $sucursal->activa ? '' : 'bg-surfaceAlt/40' }}">
                <div class="{{ $sucursal->activa ? '' : 'opacity-60' }}">
                    <p class="font-semibold">{{ $sucursal->nombre }}</p>
                    @if ($sucursal->direccion)
                        <p class="text-xs text-muted mt-0.5">{{ $sucursal->direccion }}</p>
                    @endif
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        <x-status-badge :label="$sucursal->mesas_count . ' mesas'" tone="muted" />
                        <x-status-badge :label="$sucursal->usuarios_count . ' usuarios'" tone="muted" />
                        @if ($sucursal->activa)
                            <x-status-badge label="Activa" tone="green" />
                        @else
                            <x-status-badge label="Inactiva" tone="muted" />
                        @endif
                    </div>
                </div>
                <a href="{{ route('sucursales.edit', $sucursal) }}" class="btn btn-secondary w-full mt-3">Editar</a>
            </li>
        @empty
            <li class="px-5 py-12 text-center text-sm text-muted">Aún no hay sucursales.</li>
        @endforelse
    </ul>
</div>
@endsection
