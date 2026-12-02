<?php

namespace App\Http\Controllers;

use App\Services\SucursalActiva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Cambia la sucursal que el administrador general está viendo en el panel.
 */
class SucursalActivaController extends Controller
{
    public function __invoke(Request $request, SucursalActiva $sucursalActiva): RedirectResponse
    {
        $datos = $request->validate([
            'sucursal_id' => ['nullable', 'integer', 'exists:sucursales,id'],
        ]);

        $sucursalActiva->cambiar(isset($datos['sucursal_id']) ? (int) $datos['sucursal_id'] : null);

        return back();
    }
}
