<?php

namespace App\Http\Controllers;

use App\Models\CorteCaja;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class CorteCajaController extends Controller
{
    /**
     * Historial de cortes de caja de un mes.
     */
    public function index(Request $request): View
    {
        $mesSolicitado = (string) $request->string('mes');

        $mes = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mesSolicitado)
            ? Carbon::createFromFormat('!Y-m', $mesSolicitado)->startOfMonth()
            : Carbon::today()->startOfMonth();

        $sucursalId = $this->sucursalActivaId();

        $cortes = CorteCaja::with(['usuario', 'sucursal'])
            ->when($sucursalId !== null, fn ($query) => $query->where('sucursal_id', $sucursalId))
            ->whereBetween('fecha', [$mes->toDateString(), $mes->copy()->endOfMonth()->toDateString()])
            ->orderByDesc('fecha')
            ->orderByDesc('created_at')
            ->get();

        $resumen = [
            'EFECTIVO' => $cortes->sum('total_efectivo'),
            'TARJETA' => $cortes->sum('total_tarjeta'),
            'TRANSFERENCIA' => $cortes->sum('total_transferencia'),
            'GENERAL' => $cortes->sum('total_general'),
            'VENTAS' => $cortes->sum('numero_ventas'),
        ];

        return view('cortes.index', [
            'cortes' => $cortes,
            'resumen' => $resumen,
            'mes' => $mes,
        ]);
    }

    /**
     * Detalle de un corte de caja con los pagos de ese día en su sucursal.
     */
    public function show(CorteCaja $corte): View
    {
        $this->autorizarSucursal($corte->sucursal_id);

        $corte->load(['usuario', 'sucursal']);

        $pagos = Pago::with(['mesa', 'mesero'])
            ->deSucursal($corte->sucursal_id)
            ->whereDate('fecha_hora', $corte->fecha)
            ->orderBy('fecha_hora')
            ->get();

        return view('cortes.show', [
            'corte' => $corte,
            'pagos' => $pagos,
            'cambiosDesdeCorte' => $pagos->count() !== (int) $corte->numero_ventas
                || round((float) $pagos->sum('total'), 2) !== round((float) $corte->total_general, 2),
        ]);
    }
}
