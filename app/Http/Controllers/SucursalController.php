<?php

namespace App\Http\Controllers;

use App\Models\Sucursal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Alta y edición de sucursales. Solo para el administrador general.
 *
 * Las sucursales no se borran (tienen mesas, ventas y cortes); se desactivan.
 */
class SucursalController extends Controller
{
    public function index(): View
    {
        $sucursales = Sucursal::withCount(['mesas', 'usuarios'])->orderBy('nombre')->get();

        return view('sucursales.index', compact('sucursales'));
    }

    public function create(): View
    {
        return view('sucursales.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Sucursal::create($this->validar($request) + ['activa' => true]);

        return redirect()->route('sucursales.index')->with('status', 'Sucursal creada correctamente.');
    }

    public function edit(Sucursal $sucursal): View
    {
        return view('sucursales.edit', compact('sucursal'));
    }

    public function update(Request $request, Sucursal $sucursal): RedirectResponse
    {
        $sucursal->update($this->validar($request, $sucursal) + ['activa' => $request->boolean('activa')]);

        return redirect()->route('sucursales.index')->with('status', 'Sucursal actualizada correctamente.');
    }

    /**
     * @return array{nombre: string, direccion: ?string, telefono: ?string}
     */
    protected function validar(Request $request, ?Sucursal $sucursal = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('sucursales', 'nombre')->ignore($sucursal)],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
