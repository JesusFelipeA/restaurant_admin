@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
<x-form-card title="Editar usuario" :back-route="route('usuarios.index')">
    <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="label">Nombre completo</label>
            <input name="nombre" value="{{ old('nombre', $usuario->nombre) }}"
                   class="input">
        </div>
        <div>
            <label class="label">Usuario (para iniciar sesión)</label>
            <input name="usuario" value="{{ old('usuario', $usuario->usuario) }}"
                   class="input">
        </div>
        <div>
            <label class="label">Nueva contraseña (opcional)</label>
            <input name="password" type="password" placeholder="Dejar en blanco para no cambiarla"
                   class="input">
            <p class="mt-1 text-xs text-muted">Mínimo 10 caracteres, con letras y números.</p>
        </div>
        <div>
            <label class="label">Rol</label>
            <select name="rol_id" class="input">
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('rol_id', $usuario->rol_id) == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>
        <x-sucursal-select :sucursales="$sucursales"
                           :seleccionada="$usuario->sucursal_id"
                           :vacio="$puedeElegirSucursal ? 'Todas (solo administrador general)' : null"
                           :ayuda="$puedeElegirSucursal ? 'Meseros, cajeros y despachadores deben tener sucursal. Un administrador sin sucursal ve todas.' : null" />
        <label class="flex items-start gap-3 rounded-xl border border-line bg-surfaceAlt/40 p-3.5 text-sm font-semibold cursor-pointer hover:bg-surfaceAlt/70 transition">
            <input type="hidden" name="activo" value="0">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $usuario->activo)) class="mt-0.5 w-5 h-5 shrink-0 rounded accent-[#B23B1E] cursor-pointer">
            Usuario activo (puede iniciar sesión)
        </label>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar cambios</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
