@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <p class="text-3xl font-bold text-primary">🍖 Barbacoa</p>
            <p class="text-[#6B5D53]">Panel administrativo</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="bg-white rounded-2xl shadow p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-1" for="usuario">Usuario</label>
                <input id="usuario" name="usuario" type="text" value="{{ old('usuario') }}" autofocus
                       class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1" for="password">Contraseña</label>
                <input id="password" name="password" type="password"
                       class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <button type="submit"
                    class="w-full bg-primary text-white font-semibold rounded-lg py-2.5 hover:bg-primaryDark transition">
                Iniciar sesión
            </button>
        </form>

        <p class="text-center text-xs text-[#6B5D53] mt-4">
            Solo usuarios con rol ADMINISTRADOR pueden entrar a este panel.
        </p>
    </div>
</div>
@endsection
