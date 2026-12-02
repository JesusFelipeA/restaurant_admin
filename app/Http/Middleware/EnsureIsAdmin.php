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

        if ($usuario && $usuario->activo && ! $usuario->esAdministrador() && $usuario->puedeAtenderMesas()) {
            return redirect()->route('meseros.mesas');
        }

        if (! $usuario || ! $usuario->esAdministrador()) {
            auth()->logout();

            return redirect()
                ->route('login')
                ->withErrors(['usuario' => 'Solo administradores pueden acceder a este panel.']);
        }

        return $next($request);
    }
}
