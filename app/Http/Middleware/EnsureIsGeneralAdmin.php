<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Solo el administrador general (sin sucursal asignada) puede pasar,
 * por ejemplo para dar de alta sucursales.
 */
class EnsureIsGeneralAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless((bool) $request->user()?->esAdministradorGeneral(), 403, 'Solo el administrador general puede hacer esto.');

        return $next($request);
    }
}
