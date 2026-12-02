@extends('layouts.app')

@section('title', 'Nuevo usuario')

@section('content')
<x-form-card title="Nuevo usuario" :back-route="route('usuarios.index')">
    <form method="POST" action="{{ route('usuarios.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold mb-1.5">Nombre completo</label>
            <input name="nombre" value="{{ old('nombre') }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Usuario (para iniciar sesión)</label>
            <input name="usuario" value="{{ old('usuario') }}"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Contraseña</label>
            <input name="password" type="password"
                   class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
            <p class="mt-1 text-xs text-muted">Mínimo 10 caracteres, con letras y números.</p>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1.5">Rol</label>
            <select name="rol_id" class="w-full rounded-xl border border-[#E4D8CB] px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary transition">
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('rol_id') == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-primary text-white font-semibold px-5 py-2.5 rounded-xl hover:bg-primaryDark shadow-soft transition">Guardar</button>
            <a href="{{ route('usuarios.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E4D8CB] font-semibold text-sm hover:bg-surfaceAlt transition">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
