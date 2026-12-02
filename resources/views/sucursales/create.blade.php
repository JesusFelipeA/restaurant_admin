@extends('layouts.app')

@section('title', 'Nueva sucursal')

@section('content')
<x-form-card title="Nueva sucursal" :back-route="route('sucursales.index')">
    <form method="POST" action="{{ route('sucursales.store') }}" class="space-y-5">
        @csrf
        @include('sucursales.partials.campos', ['sucursal' => null])
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar</button>
            <a href="{{ route('sucursales.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
