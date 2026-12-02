<?php

namespace App\Http\Controllers;

use App\Models\CorteCaja;
use App\Models\Mesa;
use App\Models\Pago;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class VentaController extends Controller
{
    public function index(Request $request): View
    {
        $fecha = $request->filled('fecha') ? Carbon::parse($request->string('fecha')) : Carbon::today();
        $sucursalId = $this->sucursalActivaId();

        $query = Pago::with(['mesa.sucursal', 'mesero', 'orden.detalle.producto'])
            ->deSucursal($sucursalId)
            ->whereDate('fecha_hora', $fecha)
            ->orderByDesc('fecha_hora');

        if ($request->filled('mesero_id')) {
            $query->where('mesero_id', $request->integer('mesero_id'));
        }

        if ($request->filled('mesa_id')) {
            $query->where('mesa_id', $request->integer('mesa_id'));
        }

        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->string('metodo_pago'));
        }

        $ventas = $query->get();

        $totales = [
            'EFECTIVO' => $ventas->where('metodo_pago', 'EFECTIVO')->sum('total'),
            'TARJETA' => $ventas->where('metodo_pago', 'TARJETA')->sum('total'),
            'TRANSFERENCIA' => $ventas->where('metodo_pago', 'TRANSFERENCIA')->sum('total'),
        ];

        $totalGeneral = $ventas->sum('total');

        // Ventas por producto: útil para ver qué se vendió más ese día
        $ventasPorProducto = $ventas
            ->flatMap(fn ($pago) => $pago->orden?->detalle ?? [])
            ->groupBy(fn ($detalle) => $detalle->producto?->nombre ?? 'Producto eliminado')
            ->map(fn ($grupo) => [
                'cantidad' => $grupo->sum('cantidad'),
                'total' => $grupo->sum('subtotal'),
            ])
            ->sortByDesc('total');

        return view('ventas.index', [
            'ventas' => $ventas,
            'totales' => $totales,
            'totalGeneral' => $totalGeneral,
            'ventasPorProducto' => $ventasPorProducto,
            'fecha' => $fecha,
            'meseros' => Usuario::when($sucursalId !== null, fn ($query) => $query->where('sucursal_id', $sucursalId))
                ->orderBy('nombre')
                ->get(),
            'mesas' => Mesa::with('sucursal')->deSucursal($sucursalId)->orderBy('sucursal_id')->orderBy('numero')->get(),
            'filtros' => $request->only(['mesero_id', 'mesa_id', 'metodo_pago']),
            'puedeGenerarCorte' => $sucursalId !== null,
        ]);
    }

    /** Genera (o actualiza) el corte de caja del día de la sucursal activa para el usuario autenticado. */
    public function generarCorte(Request $request): RedirectResponse
    {
        $fecha = $request->filled('fecha') ? Carbon::parse($request->string('fecha')) : Carbon::today();
        $sucursalId = $this->sucursalActivaId();

        // Cada sucursal cuadra su propia caja: con "todas" no se puede hacer un corte.
        if ($sucursalId === null) {
            return redirect()
                ->route('ventas.index', ['fecha' => $fecha->toDateString()])
                ->withErrors(['corte' => 'Elige una sucursal para generar su corte de caja.']);
        }

        $pagosDelDia = Pago::deSucursal($sucursalId)->whereDate('fecha_hora', $fecha)->get();

        CorteCaja::updateOrCreate(
            ['usuario_id' => auth()->id(), 'sucursal_id' => $sucursalId, 'fecha' => $fecha->toDateString()],
            [
                'total_efectivo' => $pagosDelDia->where('metodo_pago', 'EFECTIVO')->sum('total'),
                'total_tarjeta' => $pagosDelDia->where('metodo_pago', 'TARJETA')->sum('total'),
                'total_transferencia' => $pagosDelDia->where('metodo_pago', 'TRANSFERENCIA')->sum('total'),
                'total_general' => $pagosDelDia->sum('total'),
                'numero_ventas' => $pagosDelDia->count(),
            ]
        );

        return redirect()
            ->route('ventas.index', ['fecha' => $fecha->toDateString()])
            ->with('status', 'Corte de caja generado correctamente.');
    }
}
