{{--
    Selector de sucursal para formularios.

    - sucursales: sucursales que el usuario puede elegir.
    - seleccionada: id elegido (o null).
    - vacio: texto de la opción "sin sucursal"; si es null, la sucursal es obligatoria.
    - Si solo hay una sucursal posible y no hay opción vacía, se muestra fija.
--}}
@props([
    'sucursales',
    'seleccionada' => null,
    'vacio' => null,
    'name' => 'sucursal_id',
    'ayuda' => null,
    'inputClase' => 'input',
])

@php
    $seleccionada = old($name, $seleccionada);
    $unicaOpcion = $vacio === null && $sucursales->count() === 1 ? $sucursales->first() : null;
    $idCampo = $name.'_'.\Illuminate\Support\Str::random(6);
@endphp

<div {{ $attributes }}>
    <label class="label" for="{{ $idCampo }}">Sucursal</label>

    @if ($unicaOpcion)
        <input type="hidden" name="{{ $name }}" value="{{ $unicaOpcion->id }}">
        <p id="{{ $idCampo }}" class="{{ $inputClase }} flex items-center bg-surfaceAlt/60 font-semibold">{{ $unicaOpcion->nombre }}</p>
    @else
        <select id="{{ $idCampo }}" name="{{ $name }}" class="{{ $inputClase }}" @required($vacio === null)>
            @if ($vacio !== null)
                <option value="">{{ $vacio }}</option>
            @else
                <option value="" disabled @selected(! $seleccionada)>Elige una sucursal</option>
            @endif
            @foreach ($sucursales as $sucursal)
                <option value="{{ $sucursal->id }}" @selected((string) $seleccionada === (string) $sucursal->id)>
                    {{ $sucursal->nombre }}{{ $sucursal->activa ? '' : ' (inactiva)' }}
                </option>
            @endforeach
        </select>
    @endif

    @if ($ayuda)
        <p class="mt-1 text-xs text-muted">{{ $ayuda }}</p>
    @endif
</div>
