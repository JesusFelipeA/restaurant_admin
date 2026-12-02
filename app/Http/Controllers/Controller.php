<?php

namespace App\Http\Controllers;

use App\Services\SucursalActiva;

abstract class Controller
{
    /**
     * Id de la sucursal con la que se trabaja en el panel (null = todas).
     */
    protected function sucursalActivaId(): ?int
    {
        return app(SucursalActiva::class)->id();
    }

    /**
     * Responde 404 si el usuario no puede operar en la sucursal del registro,
     * para que no sepa siquiera que existe.
     */
    protected function autorizarSucursal(?int $sucursalId): void
    {
        abort_unless((bool) auth()->user()?->puedeOperarEnSucursal($sucursalId), 404);
    }
}
