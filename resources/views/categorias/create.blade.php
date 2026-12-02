@extends('layouts.app')

@section('title', 'Nueva categoría')

@section('content')
<x-form-card title="Nueva categoría" :back-route="route('categorias.index')">
    <form method="POST" action="{{ route('categorias.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label">Nombre</label>
            <input name="nombre" value="{{ old('nombre') }}"
                   class="input">
        </div>
        <div>
            <label class="label">Orden</label>
            <input name="orden" type="number" min="0" value="{{ old('orden', 0) }}"
                   class="input">
        </div>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar</button>
            <a href="{{ route('categorias.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
