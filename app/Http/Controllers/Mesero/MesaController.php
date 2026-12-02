<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Orden;
use App\Models\Pago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MesaController extends Controller
{
    /**
     * Mapa de mesas con su orden abierta.
     */
    public function index(Request $request): View
    {
        $mesas = Mesa::with(['sucursal', 'ordenActiva' => fn ($query) => $query->with('mesero')->withCount('detalle')])
            ->deSucursal($this->sucursalActivaId())
            ->orderBy('sucursal_id')
            ->orderBy('numero')
            ->get();

        $misPagosHoy = Pago::where('mesero_id', $request->user()->id)
            ->whereDate('fecha_hora', Carbon::today())
            ->get(['total']);

        return view('meseros.mesas', [
            'mesas' => $mesas,
            'misVentasHoy' => $misPagosHoy->sum('total'),
            'misCuentasHoy' => $misPagosHoy->count(),
        ]);
    }

    /**
     * Abre una orden en la mesa, o lleva a la que ya está abierta.
     */
    public function abrir(Request $request, Mesa $mesa): RedirectResponse
    {
        $this->autorizarSucursal($mesa->sucursal_id);

        $orden = DB::transaction(function () use ($request, $mesa): ?Orden {
            $mesa = Mesa::lockForUpdate()->findOrFail($mesa->id);

            $ordenActiva = $mesa->ordenActiva()->first();

            if ($ordenActiva) {
                return $ordenActiva;
            }

            if ($mesa->estado === 'PAGADA' || $mesa->estado === 'CUENTA_SOLICITADA') {
                return null;
            }

            $orden = Orden::create([
                'mesa_id' => $mesa->id,
                'mesero_id' => $request->user()->id,
                'estado' => 'ABIERTA',
                'subtotal' => 0,
                'total' => 0,
            ]);

            $mesa->update(['estado' => 'OCUPADA']);

            return $orden;
        });

        if (! $orden) {
            return redirect()
                ->route('meseros.mesas')
                ->withErrors(['mesa' => "La mesa {$mesa->numero} ya fue cobrada. Libérala antes de abrir una nueva orden."]);
        }

        return redirect()->route('meseros.ordenes.show', $orden);
    }

    /**
     * Deja la mesa disponible después de cobrarla.
     */
    public function liberar(Mesa $mesa): RedirectResponse
    {
        $this->autorizarSucursal($mesa->sucursal_id);

        $liberada = DB::transaction(function () use ($mesa): bool {
            $mesa = Mesa::lockForUpdate()->findOrFail($mesa->id);

            if ($mesa->ordenActiva()->exists()) {
                return false;
            }

            $mesa->update(['estado' => 'DISPONIBLE']);

            return true;
        });

        if (! $liberada) {
            return redirect()
                ->route('meseros.mesas')
                ->withErrors(['mesa' => "La mesa {$mesa->numero} todavía tiene una orden abierta."]);
        }

        return redirect()
            ->route('meseros.mesas')
            ->with('status', "Mesa {$mesa->numero} lista para nuevos clientes.");
    }
}
