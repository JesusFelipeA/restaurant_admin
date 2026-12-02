<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Ticket térmico de una orden: cuenta (antes de pagar) o ticket de pago (ya cobrada).
     */
    public function orden(Request $request, Orden $orden): View
    {
        $orden->load(['mesa.sucursal', 'mesero', 'pago', 'detalle' => fn ($query) => $query->with('producto')->orderBy('id')]);

        $this->autorizarSucursal($orden->mesa?->sucursal_id);

        $ancho = in_array((int) $request->query('ancho'), [58, 80], true)
            ? (int) $request->query('ancho')
            : (in_array(config('restaurante.ancho_ticket'), [58, 80], true) ? config('restaurante.ancho_ticket') : 80);

        return view('tickets.orden', [
            'orden' => $orden,
            'pago' => $orden->pago,
            'total' => round((float) $orden->detalle->sum('subtotal'), 2),
            'ancho' => $ancho,
            'imprimir' => $request->boolean('imprimir'),
            'negocio' => $this->datosDelNegocio($orden),
        ]);
    }

    /**
     * Datos del encabezado del ticket: los de la sucursal de la mesa
     * y, si no los tiene, los generales de config/restaurante.php.
     *
     * @return array<string, mixed>
     */
    protected function datosDelNegocio(Orden $orden): array
    {
        $negocio = config('restaurante');
        $sucursal = $orden->mesa?->sucursal;

        if ($sucursal) {
            $negocio['sucursal'] = $sucursal->nombre;
            $negocio['direccion'] = $sucursal->direccion ?: $negocio['direccion'];
            $negocio['telefono'] = $sucursal->telefono ?: $negocio['telefono'];
        }

        return $negocio;
    }
}
