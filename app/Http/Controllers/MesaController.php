<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MesaController extends Controller
{
    public function index(): View
    {
        $mesas = Mesa::with('sucursal')
            ->deSucursal($this->sucursalActivaId())
            ->orderBy('sucursal_id')
            ->orderBy('numero')
            ->get();

        return view('mesas.index', [
            'mesas' => $mesas,
            'sucursales' => $this->sucursalesDisponibles(),
            'sucursalActivaId' => $this->sucursalActivaId(),
        ]);
    }

    public function create(): View
    {
        return view('mesas.create', [
            'sucursales' => $this->sucursalesDisponibles(),
            'sucursalActivaId' => $this->sucursalActivaId(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validar($request);

        Mesa::create($data + ['estado' => 'DISPONIBLE']);

        return redirect()->route('mesas.index')->with('status', 'Mesa creada correctamente.');
    }

    public function edit(Mesa $mesa): View
    {
        $this->autorizarSucursal($mesa->sucursal_id);

        return view('mesas.edit', [
            'mesa' => $mesa,
            'sucursales' => $this->sucursalesDisponibles(),
        ]);
    }

    public function update(Request $request, Mesa $mesa): RedirectResponse
    {
        $this->autorizarSucursal($mesa->sucursal_id);

        $data = $this->validar($request, $mesa);

        // Cambiar de sucursal una mesa con historial movería sus ventas pasadas a otra sucursal.
        if ($data['sucursal_id'] !== $mesa->sucursal_id && $mesa->ordenes()->exists()) {
            return back()->withErrors(['sucursal_id' => "La mesa {$mesa->numero} ya tiene ventas registradas; no se puede cambiar de sucursal. Crea una mesa nueva en la otra sucursal."]);
        }

        $mesa->update($data);

        return redirect()->route('mesas.index')->with('status', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa): RedirectResponse
    {
        $this->autorizarSucursal($mesa->sucursal_id);

        if ($mesa->estado !== 'DISPONIBLE') {
            return back()->withErrors(['mesa' => 'Solo puedes eliminar una mesa que esté disponible (sin cuenta activa).']);
        }

        if ($mesa->ordenes()->exists()) {
            return back()->withErrors(['mesa' => "La mesa {$mesa->numero} tiene ventas registradas y no se puede eliminar."]);
        }

        $mesa->delete();

        return redirect()->route('mesas.index')->with('status', 'Mesa eliminada.');
    }

    /**
     * Valida la mesa. El número no se repite dentro de la misma sucursal.
     *
     * @return array{sucursal_id: int, numero: int, capacidad: int}
     */
    protected function validar(Request $request, ?Mesa $mesa = null): array
    {
        // Un administrador de sucursal siempre crea mesas en la suya.
        $sucursalFija = $request->user()->sucursal_id;

        if ($sucursalFija !== null) {
            $request->merge(['sucursal_id' => $sucursalFija]);
        }

        $data = $request->validate([
            'sucursal_id' => ['required', 'integer', Rule::exists('sucursales', 'id')->where('activa', true)],
            'numero' => [
                'required', 'integer', 'min:1',
                Rule::unique('mesas', 'numero')
                    ->where('sucursal_id', $request->integer('sucursal_id'))
                    ->ignore($mesa),
            ],
            'capacidad' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'numero.unique' => 'Ya existe una mesa con ese número en esta sucursal.',
            'sucursal_id.required' => 'Elige la sucursal de la mesa.',
        ]);

        return [
            'sucursal_id' => (int) $data['sucursal_id'],
            'numero' => (int) $data['numero'],
            'capacidad' => (int) $data['capacidad'],
        ];
    }

    /**
     * Sucursales en las que el usuario puede dar de alta mesas.
     *
     * @return Collection<int, Sucursal>
     */
    protected function sucursalesDisponibles(): Collection
    {
        $sucursalFija = auth()->user()->sucursal_id;

        return Sucursal::activas()
            ->when($sucursalFija !== null, fn ($query) => $query->whereKey($sucursalFija))
            ->orderBy('nombre')
            ->get();
    }
}
