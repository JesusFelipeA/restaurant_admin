@extends('layouts.app')

@section('title', 'Mesas')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Mesas</h1>
    <a href="{{ route('mesas.create') }}" class="bg-primary text-white font-semibold px-4 py-2 rounded-lg hover:bg-primaryDark">
        + Nueva mesa
    </a>
</div>

@php
    $estadoBadge = [
        'DISPONIBLE' => 'bg-[#2F7D4F]/10 text-[#2F7D4F]',
        'OCUPADA' => 'bg-[#3B6B8C]/10 text-[#3B6B8C]',
        'CUENTA_SOLICITADA' => 'bg-[#B23A2E]/10 text-[#B23A2E]',
        'PAGADA' => 'bg-black/5 text-[#6B5D53]',
    ];
@endphp

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach ($mesas as $mesa)
        <div class="bg-white rounded-2xl border border-[#E4D8CB] p-4">
            <p class="font-bold text-lg">Mesa {{ $mesa->numero }}</p>
            <p class="text-sm text-[#6B5D53] mb-2">{{ $mesa->capacidad }} personas</p>
            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $estadoBadge[$mesa->estado] }}">
                {{ $mesa->estado }}
            </span>
            <div class="mt-3 flex gap-3 text-sm">
                <a href="{{ route('mesas.edit', $mesa) }}" class="text-primary font-semibold hover:underline">Editar</a>
                @if ($mesa->estado === 'DISPONIBLE')
                    <form action="{{ route('mesas.destroy', $mesa) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar esta mesa?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 font-semibold hover:underline">Eliminar</button>
                    </form>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
