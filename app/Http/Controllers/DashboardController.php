<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Pago;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hoy = Carbon::today();

        $pagosHoy = Pago::whereDate('fecha_hora', $hoy)->get();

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

        $mesasPorEstado = Mesa::all()->groupBy('estado')->map->count();

        return view('dashboard.index', [
            'totalesPorMetodo' => $totalesPorMetodo,
            'totalGeneral' => $totalGeneral,
            'numeroVentas' => $numeroVentas,
            'ventasPorMesero' => $ventasPorMesero,
            'mesasPorEstado' => $mesasPorEstado,
            'fecha' => $hoy,
        ]);
    }
}
