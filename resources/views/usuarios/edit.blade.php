@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
<x-form-card title="Editar usuario" :back-route="route('usuarios.index')">
    <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold mb-1.5">Nombre completo</label>
            <input name="nombre" value="{{ old('nombre', $usuario->nombre) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Usuario (para iniciar sesión)</label>
            <input name="usuario" value="{{ old('usuario', $usuario->usuario) }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Nueva contraseña (opcional)</label>
            <input name="password" type="password" placeholder="Dejar en blanco para no cambiarla"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition placeholder:text-muted/60">
            <p class="mt-1 text-xs text-muted">Mínimo 10 caracteres, con letras y números.</p>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Rol</label>
            <select name="rol_id" class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('rol_id', $usuario->rol_id) == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>
        <label class="flex items-center gap-2 text-sm font-semibold">
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $usuario->activo)) class="rounded border-[#E4D8CB] text-primary focus:ring-primary/40">
            Usuario activo (puede iniciar sesión)
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">Guardar cambios</button>
            <a href="{{ route('usuarios.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E4D8CB] font-semibold text-sm hover:bg-surfaceAlt transition">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
