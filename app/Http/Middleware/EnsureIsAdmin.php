<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        // Un mesero activo que entra al panel de admin se manda a su propio panel.
        if ($usuario && $usuario->activo && ! $usuario->esAdministrador() && $usuario->puedeAtenderMesas()) {
            return redirect()->route('meseros.mesas');
        }

        // Se revisa en cada petición: si a un admin se le quita el rol o se le
        // desactiva, pierde el acceso de inmediato aunque tenga sesión abierta.
        if (! $usuario || ! $usuario->activo || ! $usuario->esAdministrador() || ! $usuario->trabajaEnSucursalActiva()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['usuario' => 'Solo administradores activos pueden acceder a este panel.']);
        }

        return $next($request);
    }
}
