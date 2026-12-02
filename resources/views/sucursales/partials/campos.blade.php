<div>
    <label class="label" for="nombre">Nombre</label>
    <input id="nombre" name="nombre" value="{{ old('nombre', $sucursal?->nombre) }}" required maxlength="100"
           placeholder="Ej. Sucursal Centro" class="input">
</div>
<div>
    <label class="label" for="direccion">Dirección <span class="font-normal text-muted">(opcional)</span></label>
    <input id="direccion" name="direccion" value="{{ old('direccion', $sucursal?->direccion) }}" maxlength="255"
           placeholder="Calle, número y colonia" class="input">
    <p class="mt-1 text-xs text-muted">Aparece en los tickets de esta sucursal.</p>
</div>
<div>
    <label class="label" for="telefono">Teléfono <span class="font-normal text-muted">(opcional)</span></label>
    <input id="telefono" name="telefono" value="{{ old('telefono', $sucursal?->telefono) }}" maxlength="30" inputmode="tel"
           class="input">
</div>
