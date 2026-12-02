@extends('layouts.app')

@section('title', 'Editar sucursal')

@section('content')
<x-form-card title="Editar {{ $sucursal->nombre }}" :back-route="route('sucursales.index')">
    <form method="POST" action="{{ route('sucursales.update', $sucursal) }}" class="space-y-5">
        @csrf
        @method('PUT')
        @include('sucursales.partials.campos', ['sucursal' => $sucursal])
        <label class="flex items-start gap-3 rounded-xl border border-line bg-surfaceAlt/40 p-3.5 text-sm font-semibold cursor-pointer hover:bg-surfaceAlt/70 transition">
            <input type="hidden" name="activa" value="0">
            <input type="checkbox" name="activa" value="1" @checked(old('activa', $sucursal->activa)) class="mt-0.5 w-5 h-5 shrink-0 rounded accent-[#B23B1E] cursor-pointer">
            <span>
                Sucursal activa
                <span class="block mt-0.5 text-xs font-normal text-muted">Si la desactivas, su personal ya no podrá iniciar sesión. Sus ventas y cortes se conservan.</span>
            </span>
        </label>
        <div class="flex flex-col sm:flex-row-reverse gap-3 pt-5 mt-2 border-t border-line">
            <button type="submit" class="btn btn-primary w-full sm:w-auto sm:min-w-[160px]">Guardar cambios</button>
            <a href="{{ route('sucursales.index') }}" class="btn btn-secondary w-full sm:w-auto">Cancelar</a>
        </div>
    </form>
</x-form-card>
@endsection
