@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Usuarios</h1>
    <a href="{{ route('usuarios.create') }}" class="bg-primary text-white font-semibold px-4 py-2 rounded-lg hover:bg-primaryDark">
        + Nuevo usuario
    </a>
</div>

<div class="bg-white rounded-2xl border border-[#E4D8CB] overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surfaceAlt text-left">
            <tr>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Usuario</th>
                <th class="px-4 py-3">Rol</th>
                <th class="px-4 py-3">Estado</th>
                <th class="px-4 py-3 text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr class="border-t border-[#F3EBE2] {{ ! $usuario->activo ? 'opacity-50' : '' }}">
                    <td class="px-4 py-3 font-semibold">{{ $usuario->nombre }}</td>
                    <td class="px-4 py-3">{{ $usuario->usuario }}</td>
                    <td class="px-4 py-3">{{ $usuario->rol->nombre }}</td>
                    <td class="px-4 py-3">
                        @if ($usuario->activo)
                            <span class="text-xs font-semibold text-[#2F7D4F] bg-[#2F7D4F]/10 px-2 py-1 rounded-full">Activo</span>
                        @else
                            <span class="text-xs font-semibold text-[#6B5D53] bg-black/5 px-2 py-1 rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-3">
                        <a href="{{ route('usuarios.edit', $usuario) }}" class="text-primary font-semibold hover:underline">Editar</a>
                        @if ($usuario->id !== auth()->id() && $usuario->activo)
                            <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="inline"
                                  onsubmit="return confirm('¿Desactivar este usuario?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Desactivar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
