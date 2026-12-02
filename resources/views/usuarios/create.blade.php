@extends('layouts.app')

@section('title', 'Nuevo usuario')

@section('content')
<x-form-card title="Nuevo usuario" :back-route="route('usuarios.index')">
    <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label">Nombre completo</label>
            <input name="nombre" value="{{ old('nombre') }}"
                   class="input">
        </div>
        <div>
            <label class="label">Usuario (para iniciar sesión)</label>
            <input name="usuario" value="{{ old('usuario') }}"
                   class="input">
        </div>
        <div>
            <label class="label">Contraseña</label>
            <input name="password" type="password"
                   class="input">
            <p class="mt-1 text-xs text-muted">Mínimo 10 caracteres, con letras y números.</p>
        </div>
        <div>
            <label class="label">Rol</label>
            <select name="rol_id" class="input">
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('rol_id') == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>
        <x-sucursal-select :sucursales="$sucursales"
                           :seleccionada="app(\App\Services\SucursalActiva::class)->id()"
                           :vacio="$puedeElegirSucursal ? 'Todas (solo administrador general)' : null"
                           :ayuda="$puedeElegirSucursal ? 'Meseros, cajeros y despachadores deben tener sucursal. Un administrador sin sucursal ve todas.' : null" />
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
