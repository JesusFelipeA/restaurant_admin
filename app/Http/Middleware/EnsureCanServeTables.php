<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanServeTables
{
    /**
     * Solo deja pasar a usuarios activos, con un rol que atiende mesas
     * y cuya sucursal siga activa.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->activo || ! $usuario->puedeAtenderMesas() || ! $usuario->trabajaEnSucursalActiva()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['usuario' => 'Tu usuario no tiene acceso a la vista de meseros.']);
        }

        return $next($request);
    }
}
