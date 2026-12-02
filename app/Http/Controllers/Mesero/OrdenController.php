<?php

namespace App\Http\Controllers\Mesero;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\DetalleOrden;
use App\Models\Mesa;
use App\Models\Orden;
use App\Models\Producto;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OrdenController extends Controller implements HasMiddleware
{
    /**
     * Todas las acciones reciben una orden: solo se permite si su mesa es de la
     * sucursal del usuario.
     *
     * @return list<Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function (Request $request, Closure $next): Response {
                $orden = $request->route('orden');

                if ($orden instanceof Orden) {
                    abort_unless((bool) $request->user()?->puedeOperarEnSucursal($orden->mesa?->sucursal_id), 404);
                }

                return $next($request);
            }),
        ];
    }

    public function show(Orden $orden): View|RedirectResponse
    {
        if (! $orden->estaActiva()) {
            return $this->ordenCerrada($orden);
        }

        $orden->load(['mesa', 'mesero', 'detalle' => fn ($query) => $query->with('producto')->orderBy('id')]);

        $categorias = Categoria::with(['productos' => fn ($query) => $query->where('activo', true)->orderBy('nombre')])
            ->orderBy('orden')
            ->get()
            ->filter(fn (Categoria $categoria): bool => $categoria->productos->isNotEmpty())
            ->values();

        return view('meseros.orden', [
            'orden' => $orden,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Agrega uno o varios productos a la orden.
     */
    public function agregarProductos(Request $request, Orden $orden): RedirectResponse
    {
        $datos = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:60'],
            'items.*.producto_id' => ['required', 'integer', 'exists:productos,id'],
            'items.*.cantidad' => ['required', 'numeric', 'min:0.01', 'max:999'],
            'items.*.observaciones' => ['nullable', 'string', 'max:255'],
        ], [], [
            'items' => 'productos',
            'items.*.cantidad' => 'cantidad',
            'items.*.observaciones' => 'nota',
        ]);

        $productos = Producto::whereIn('id', collect($datos['items'])->pluck('producto_id'))->get()->keyBy('id');

        foreach ($datos['items'] as $item) {
            $producto = $productos[$item['producto_id']];

            if (! $producto->activo) {
                throw ValidationException::withMessages(['items' => "{$producto->nombre} ya no está disponible."]);
            }

            if ($producto->tipo !== 'PESO' && floor((float) $item['cantidad']) != (float) $item['cantidad']) {
                throw ValidationException::withMessages(['items' => "La cantidad de {$producto->nombre} debe ser un número entero."]);
            }
        }

        $estadoAnterior = DB::transaction(function () use ($orden, $datos, $productos): ?string {
            $orden = Orden::lockForUpdate()->findOrFail($orden->id);

            if (! $orden->estaActiva()) {
                return null;
            }

            $estadoAnterior = $orden->estado;

            foreach ($datos['items'] as $item) {
                $producto = $productos[$item['producto_id']];
                $observaciones = filled($item['observaciones'] ?? null) ? trim($item['observaciones']) : null;
                $cantidad = round((float) $item['cantidad'], 2);

                $existente = $orden->detalle()
                    ->where('producto_id', $producto->id)
                    ->where('estado_preparacion', 'PENDIENTE')
                    ->where('precio_unitario', $producto->precio)
                    ->when(
                        $observaciones === null,
                        fn ($query) => $query->whereNull('observaciones'),
                        fn ($query) => $query->where('observaciones', $observaciones),
                    )
                    ->first();

                if ($existente) {
                    $nuevaCantidad = round((float) $existente->cantidad + $cantidad, 2);
                    $existente->update([
                        'cantidad' => $nuevaCantidad,
                        'subtotal' => round($nuevaCantidad * (float) $existente->precio_unitario, 2),
                    ]);

                    continue;
                }

                $orden->detalle()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal' => round($cantidad * (float) $producto->precio, 2),
                    'observaciones' => $observaciones,
                ]);
            }

            if ($orden->estado !== 'EN_CONSUMO') {
                $orden->update(['estado' => 'EN_CONSUMO']);
                Mesa::whereKey($orden->mesa_id)->update(['estado' => 'OCUPADA']);
            }

            $orden->recalcularTotales();

            return $estadoAnterior;
        });

        if ($estadoAnterior === null) {
            return $this->ordenCerrada($orden);
        }

        $piezas = count($datos['items']);
        $mensaje = $piezas === 1 ? 'Producto agregado a la orden.' : "{$piezas} productos agregados a la orden.";

        if ($estadoAnterior === 'CUENTA_SOLICITADA') {
            $mensaje .= ' La cuenta volvió a "En consumo": pídela de nuevo cuando terminen.';
        }

        return redirect()
            ->route('meseros.ordenes.show', $orden)
            ->with('status', $mensaje);
    }

    /**
     * Cambia la cantidad de un producto de la orden.
     */
    public function actualizarCantidad(Request $request, Orden $orden, DetalleOrden $detalle): RedirectResponse
    {
        abort_unless((int) $detalle->orden_id === (int) $orden->id, 404);

        $datos = $request->validate([
            'cantidad' => ['required', 'numeric', 'min:0.01', 'max:999'],
        ]);

        $detalle->loadMissing('producto');
        $cantidad = round((float) $datos['cantidad'], 2);

        if ($detalle->producto?->tipo !== 'PESO' && floor($cantidad) != $cantidad) {
            throw ValidationException::withMessages(['cantidad' => 'La cantidad debe ser un número entero.']);
        }

        if (! $orden->estaActiva()) {
            return $this->ordenCerrada($orden);
        }

        DB::transaction(function () use ($orden, $detalle, $cantidad): void {
            $detalle->update([
                'cantidad' => $cantidad,
                'subtotal' => round($cantidad * (float) $detalle->precio_unitario, 2),
            ]);

            $orden->recalcularTotales();
        });

        return redirect()->route('meseros.ordenes.show', [$orden, 'vista' => 'cuenta']);
    }

    /**
     * Quita un producto de la orden.
     */
    public function quitarProducto(Orden $orden, DetalleOrden $detalle): RedirectResponse
    {
        abort_unless((int) $detalle->orden_id === (int) $orden->id, 404);

        if (! $orden->estaActiva()) {
            return $this->ordenCerrada($orden);
        }

        DB::transaction(function () use ($orden, $detalle): void {
            $detalle->delete();
            $orden->recalcularTotales();
        });

        return redirect()
            ->route('meseros.ordenes.show', [$orden, 'vista' => 'cuenta'])
            ->with('status', 'Producto quitado de la orden.');
    }

    /**
     * Marca que la mesa pidió la cuenta.
     */
    public function pedirCuenta(Orden $orden): RedirectResponse
    {
        if (! $orden->estaActiva()) {
            return $this->ordenCerrada($orden);
        }

        if (! $orden->detalle()->exists()) {
            return back()->withErrors(['orden' => 'Agrega al menos un producto antes de pedir la cuenta.']);
        }

        DB::transaction(function () use ($orden): void {
            $orden->update(['estado' => 'CUENTA_SOLICITADA']);
            Mesa::whereKey($orden->mesa_id)->update(['estado' => 'CUENTA_SOLICITADA']);
        });

        return redirect()
            ->route('meseros.ordenes.show', [$orden, 'vista' => 'cuenta'])
            ->with('status', 'Cuenta enviada a caja. El administrador la cobrará.');
    }

    /**
     * Cancela una orden que todavía no tiene productos.
     */
    public function cancelar(Orden $orden): RedirectResponse
    {
        if (! $orden->estaActiva()) {
            return $this->ordenCerrada($orden);
        }

        if ($orden->detalle()->exists()) {
            return back()->withErrors(['orden' => 'Quita todos los productos antes de cancelar la orden.']);
        }

        DB::transaction(function () use ($orden): void {
            $orden->update(['estado' => 'CANCELADA']);
            Mesa::whereKey($orden->mesa_id)->update(['estado' => 'DISPONIBLE']);
        });

        return redirect()
            ->route('meseros.mesas')
            ->with('status', "Orden de la mesa {$orden->mesa->numero} cancelada.");
    }

    private function ordenCerrada(Orden $orden): RedirectResponse
    {
        return redirect()
            ->route('meseros.mesas')
            ->withErrors(['orden' => "La orden de la mesa {$orden->mesa->numero} ya está cerrada."]);
    }
}
