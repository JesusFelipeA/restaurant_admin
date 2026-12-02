<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Orden;
use App\Models\Pago;
use App\Models\Sucursal;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hoy = Carbon::today();
        $sucursalId = $this->sucursalActivaId();

        $pagosHoy = Pago::with('mesa')->deSucursal($sucursalId)->whereDate('fecha_hora', $hoy)->get();

        $totalesPorMetodo = [
            'EFECTIVO' => $pagosHoy->where('metodo_pago', 'EFECTIVO')->sum('total'),
            'TARJETA' => $pagosHoy->where('metodo_pago', 'TARJETA')->sum('total'),
            'TRANSFERENCIA' => $pagosHoy->where('metodo_pago', 'TRANSFERENCIA')->sum('total'),
        ];

        $totalGeneral = $pagosHoy->sum('total');
        $numeroVentas = $pagosHoy->count();

        $ventasPorMesero = $pagosHoy
            ->load('mesero')
            ->groupBy(fn ($pago) => $pago->mesero?->nombre ?? 'Sin asignar')
            ->map(fn ($grupo) => [
                'total' => $grupo->sum('total'),
                'ventas' => $grupo->count(),
            ])
            ->sortByDesc('total');

        $mesasPorEstado = Mesa::deSucursal($sucursalId)->get()->groupBy('estado')->map->count();

        // Al ver todas las sucursales, se comparan entre sí.
        $ventasPorSucursal = $sucursalId === null
            ? Sucursal::orderBy('nombre')->get()->map(function (Sucursal $sucursal) use ($pagosHoy) {
                $pagos = $pagosHoy->filter(fn ($pago) => $pago->mesa?->sucursal_id === $sucursal->id);

                return [
                    'nombre' => $sucursal->nombre,
                    'activa' => $sucursal->activa,
                    'total' => $pagos->sum('total'),
                    'ventas' => $pagos->count(),
                ];
            })
            : collect();

        return view('dashboard.index', [
            'totalesPorMetodo' => $totalesPorMetodo,
            'totalGeneral' => $totalGeneral,
            'numeroVentas' => $numeroVentas,
            'ventasPorMesero' => $ventasPorMesero,
            'ventasPorSucursal' => $ventasPorSucursal,
            'mesasPorEstado' => $mesasPorEstado,
            'cuentasPorCobrar' => Orden::deSucursal($sucursalId)->where('estado', 'CUENTA_SOLICITADA')->count(),
            'fecha' => $hoy,
        ]);
    }
}
