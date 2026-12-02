<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Orden;
use App\Models\Pago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CobroController extends Controller
{
    /**
     * Cuentas pedidas por los meseros, otras mesas abiertas y mesas pagadas por liberar.
     */
    public function index(): View
    {
        $sucursalId = $this->sucursalActivaId();

        $ordenesAbiertas = Orden::with(['mesa.sucursal', 'mesero'])
            ->withCount('detalle')
            ->deSucursal($sucursalId)
            ->whereIn('estado', Orden::ESTADOS_ACTIVOS)
            ->orderBy('updated_at')
            ->get();

        return view('cobros.index', [
            'porCobrar' => $ordenesAbiertas->where('estado', 'CUENTA_SOLICITADA')->values(),
            'enConsumo' => $ordenesAbiertas->where('estado', '!=', 'CUENTA_SOLICITADA')->values(),
            'porLiberar' => Mesa::with('sucursal')->deSucursal($sucursalId)->where('estado', 'PAGADA')->orderBy('numero')->get(),
            'mostrarSucursal' => $sucursalId === null,
        ]);
    }

    /**
     * Detalle de la cuenta y formulario de cobro.
     */
    public function show(Orden $orden): View|RedirectResponse
    {
        $this->autorizarSucursal($orden->mesa?->sucursal_id);

        if (! $orden->estaActiva()) {
            return redirect()
                ->route('cobros.index')
                ->withErrors(['orden' => "La cuenta de la mesa {$orden->mesa->numero} ya está cerrada."]);
        }

        $orden->load(['mesa', 'mesero', 'detalle' => fn ($query) => $query->with('producto')->orderBy('id')]);

        return view('cobros.show', ['orden' => $orden]);
    }

    /**
     * Registra el pago de la orden y deja la mesa como pagada.
     */
    public function store(Request $request, Orden $orden): RedirectResponse
    {
        $this->autorizarSucursal($orden->mesa?->sucursal_id);

        $datos = $request->validate([
            'metodo_pago' => ['required', 'in:EFECTIVO,TARJETA,TRANSFERENCIA'],
            'monto_recibido' => ['nullable', 'required_if:metodo_pago,EFECTIVO', 'numeric', 'min:0', 'max:999999'],
            'total_visto' => ['required', 'numeric'],
        ], [
            'monto_recibido.required_if' => 'Escribe con cuánto paga el cliente.',
        ], [
            'metodo_pago' => 'método de pago',
            'monto_recibido' => 'monto recibido',
        ]);

        $resultado = DB::transaction(function () use ($orden, $datos): Pago|string {
            $orden = Orden::lockForUpdate()->findOrFail($orden->id);

            if (! $orden->estaActiva() || $orden->pago()->exists()) {
                return 'Esta cuenta ya fue cobrada o cerrada.';
            }

            $orden->recalcularTotales();
            $total = round((float) $orden->total, 2);

            if ($total <= 0) {
                return 'La cuenta no tiene productos para cobrar.';
            }

            // Si el mesero agregó o quitó productos mientras se cobraba, no se cobra un total viejo.
            if ($total !== round((float) $datos['total_visto'], 2)) {
                return 'La cuenta cambió mientras la cobrabas. Revisa el nuevo total: $'.number_format($total, 2).'.';
            }

            $esEfectivo = $datos['metodo_pago'] === 'EFECTIVO';
            $recibido = $esEfectivo ? round((float) $datos['monto_recibido'], 2) : null;

            if ($esEfectivo && $recibido < $total) {
                return 'El monto recibido es menor al total de $'.number_format($total, 2).'.';
            }

            $pago = Pago::create([
                'orden_id' => $orden->id,
                'mesa_id' => $orden->mesa_id,
                'mesero_id' => $orden->mesero_id,
                'total' => $total,
                'metodo_pago' => $datos['metodo_pago'],
                'monto_recibido' => $recibido,
                'cambio' => $esEfectivo ? round($recibido - $total, 2) : null,
                'fecha_hora' => now(),
            ]);

            $orden->update(['estado' => 'PAGADA']);
            Mesa::whereKey($orden->mesa_id)->update(['estado' => 'PAGADA']);

            return $pago;
        });

        if (is_string($resultado)) {
            return redirect()
                ->route('cobros.show', $orden)
                ->withErrors(['monto_recibido' => $resultado])
                ->withInput();
        }

        $mensaje = "Mesa {$orden->mesa->numero} cobrada: $".number_format((float) $resultado->total, 2).'.';

        if ($resultado->cambio !== null) {
            $mensaje .= ' Cambio a entregar: $'.number_format((float) $resultado->cambio, 2).'.';
        }

        return redirect()
            ->route('cobros.index')
            ->with('status', $mensaje)
            ->with('ticket_orden', $orden->id);
    }

    /**
     * Deja disponible una mesa ya cobrada.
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
                ->route('cobros.index')
                ->withErrors(['mesa' => "La mesa {$mesa->numero} todavía tiene una cuenta abierta."]);
        }

        return redirect()
            ->route('cobros.index')
            ->with('status', "Mesa {$mesa->numero} liberada.");
    }
}
