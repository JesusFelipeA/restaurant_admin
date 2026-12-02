@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <p class="text-sm text-muted"><span class="font-bold text-ink">{{ $usuarios->count() }}</span> usuarios registrados</p>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary w-full sm:w-auto">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo usuario
    </a>
</div>

<div class="card overflow-hidden">
    {{-- Tabla (tablet / escritorio) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="table-head">
                <tr>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Sucursal</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="table-body">
                @forelse ($usuarios as $usuario)
                    <tr class="hover:bg-surfaceAlt/40 transition {{ ! $usuario->activo ? 'opacity-50' : '' }}">
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-primary/10 text-primary text-sm font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($usuario->nombre, 0, 1)) }}
                                </span>
                                <span class="font-semibold">{{ $usuario->nombre }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $usuario->usuario }}</td>
                        <td>
                            <x-status-badge :label="$usuario->rol->nombre" tone="{{ $usuario->rol->nombre === 'ADMINISTRADOR' ? 'amber' : 'blue' }}" />
                        </td>
                        <td class="text-muted">{{ $usuario->sucursal?->nombre ?? 'Todas' }}</td>
                        <td>
                            @if ($usuario->activo)
                                <x-status-badge label="Activo" tone="green" />
                            @else
                                <x-status-badge label="Inactivo" tone="muted" />
                            @endif
                        </td>
                        <td class="text-right whitespace-nowrap">
                            <a href="{{ route('usuarios.edit', $usuario) }}" class="link-action text-primary hover:bg-primary/10">Editar</a>
                            @if ($usuario->id !== auth()->id() && $usuario->activo)
                                <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="inline"
                                      onsubmit="return confirm('¿Desactivar este usuario?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-action text-danger hover:bg-danger/10">Desactivar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="!py-12 text-center text-muted">Aún no hay usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Lista (móvil) --}}
    <ul class="md:hidden divide-y divide-surfaceAlt">
        @forelse ($usuarios as $usuario)
            <li class="p-4 {{ ! $usuario->activo ? 'bg-surfaceAlt/40' : '' }}">
                <div class="flex items-center gap-3 {{ ! $usuario->activo ? 'opacity-60' : '' }}">
                    <span class="w-11 h-11 rounded-xl bg-primary/10 text-primary font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($usuario->nombre, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold truncate">{{ $usuario->nombre }}</p>
                        <p class="text-xs text-muted truncate">{{ $usuario->usuario }}</p>
                    </div>
                </div>
                <div class="mt-2.5 flex flex-wrap gap-1.5 {{ ! $usuario->activo ? 'opacity-60' : '' }}">
                    <x-status-badge :label="$usuario->rol->nombre" tone="{{ $usuario->rol->nombre === 'ADMINISTRADOR' ? 'amber' : 'blue' }}" />
                    <x-status-badge :label="$usuario->sucursal?->nombre ?? 'Todas las sucursales'" tone="muted" />
                    @if ($usuario->activo)
                        <x-status-badge label="Activo" tone="green" />
                    @else
                        <x-status-badge label="Inactivo" tone="muted" />
                    @endif
                </div>
                <div class="mt-3 grid {{ $usuario->id !== auth()->id() && $usuario->activo ? 'grid-cols-2' : 'grid-cols-1' }} gap-2">
                    <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-secondary">Editar</a>
                    @if ($usuario->id !== auth()->id() && $usuario->activo)
                        <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST"
                              onsubmit="return confirm('¿Desactivar este usuario?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn w-full bg-danger/10 text-danger hover:bg-danger/15">Desactivar</button>
                        </form>
                    @endif
                </div>
            </li>
        @empty
            <li class="px-5 py-12 text-center text-sm text-muted">Aún no hay usuarios.</li>
        @endforelse
    </ul>
</div>
@endsection
