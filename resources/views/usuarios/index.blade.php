@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $usuarios->count() }} usuarios registrados</p>
    <a href="{{ route('usuarios.create') }}"
       class="inline-flex items-center gap-1.5 bg-primary text-white font-semibold px-4 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo usuario
    </a>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB]/70 shadow-soft overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surfaceAlt/70 text-left text-xs uppercase tracking-wide text-muted">
            <tr>
                <th class="px-5 py-3 font-semibold">Nombre</th>
                <th class="px-5 py-3 font-semibold">Usuario</th>
                <th class="px-5 py-3 font-semibold">Rol</th>
                <th class="px-5 py-3 font-semibold">Estado</th>
                <th class="px-5 py-3 font-semibold text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#F3EBE2]">
            @forelse ($usuarios as $usuario)
                <tr class="hover:bg-surfaceAlt/40 transition {{ ! $usuario->activo ? 'opacity-50' : '' }}">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-primary/10 text-primary text-xs font-bold flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($usuario->nombre, 0, 1)) }}
                            </span>
                            <span class="font-semibold">{{ $usuario->nombre }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 text-muted">{{ $usuario->usuario }}</td>
                    <td class="px-5 py-3.5">
                        <x-status-badge :label="$usuario->rol->nombre" tone="{{ $usuario->rol->nombre === 'ADMINISTRADOR' ? 'amber' : 'blue' }}" />
                    </td>
                    <td class="px-5 py-3.5">
                        @if ($usuario->activo)
                            <x-status-badge label="Activo" tone="green" />
                        @else
                            <x-status-badge label="Inactivo" tone="muted" />
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-4">
                        <a href="{{ route('usuarios.edit', $usuario) }}" class="text-primary font-semibold hover:underline">Editar</a>
                        @if ($usuario->id !== auth()->id() && $usuario->activo)
                            <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="inline"
                                  onsubmit="return confirm('¿Desactivar este usuario?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[#B23A2E] font-semibold hover:underline">Desactivar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-muted">Aún no hay usuarios.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
