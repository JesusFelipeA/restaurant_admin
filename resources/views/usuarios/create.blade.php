@extends('layouts.app')

@section('title', 'Nuevo usuario')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nuevo usuario</h1>

<form method="POST" action="{{ route('usuarios.store') }}" class="bg-white rounded-2xl border border-[#E4D8CB] p-6 max-w-lg space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-semibold mb-1">Nombre completo</label>
        <input name="nombre" value="{{ old('nombre') }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Usuario (para iniciar sesión)</label>
        <input name="usuario" value="{{ old('usuario') }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Contraseña</label>
        <input name="password" type="password" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Rol</label>
        <select name="rol_id" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
            @foreach ($roles as $rol)
                <option value="{{ $rol->id }}" @selected(old('rol_id') == $rol->id)>{{ $rol->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="bg-primary text-white font-semibold px-5 py-2 rounded-lg hover:bg-primaryDark">Guardar</button>
        <a href="{{ route('usuarios.index') }}" class="px-5 py-2 rounded-lg border border-[#E4D8CB] font-semibold">Cancelar</a>
    </div>
</form>
@endsection
