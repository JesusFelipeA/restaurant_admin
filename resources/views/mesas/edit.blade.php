@extends('layouts.app')

@section('title', 'Editar mesa')

@section('content')
<h1 class="text-2xl font-bold mb-6">Editar Mesa {{ $mesa->numero }}</h1>

<form method="POST" action="{{ route('mesas.update', $mesa) }}" class="bg-white rounded-2xl border border-[#E4D8CB] p-6 max-w-md space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-sm font-semibold mb-1">Número de mesa</label>
        <input name="numero" type="number" min="1" value="{{ old('numero', $mesa->numero) }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Capacidad (personas)</label>
        <input name="capacidad" type="number" min="1" value="{{ old('capacidad', $mesa->capacidad) }}" class="w-full rounded-lg border border-[#E4D8CB] px-3 py-2">
    </div>
    <p class="text-xs text-[#6B5D53]">
        El estado de la mesa ({{ $mesa->estado }}) lo controla la app de meseros automáticamente y no se edita aquí.
    </p>
    <div class="flex gap-3">
        <button type="submit" class="bg-primary text-white font-semibold px-5 py-2 rounded-lg hover:bg-primaryDark">Guardar cambios</button>
        <a href="{{ route('mesas.index') }}" class="px-5 py-2 rounded-lg border border-[#E4D8CB] font-semibold">Cancelar</a>
    </div>
</form>
@endsection
