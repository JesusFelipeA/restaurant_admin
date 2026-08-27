<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MesaController extends Controller
{
    public function index(): View
    {
        $mesas = Mesa::orderBy('numero')->get();

        return view('mesas.index', compact('mesas'));
    }

    public function create(): View
    {
        return view('mesas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'numero' => ['required', 'integer', 'min:1', 'unique:mesas,numero'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        Mesa::create($data + ['estado' => 'DISPONIBLE']);

        return redirect()->route('mesas.index')->with('status', 'Mesa creada correctamente.');
    }

    public function edit(Mesa $mesa): View
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa): RedirectResponse
    {
        $data = $request->validate([
            'numero' => ['required', 'integer', 'min:1', 'unique:mesas,numero,' . $mesa->id],
            'capacidad' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $mesa->update($data);

        return redirect()->route('mesas.index')->with('status', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa): RedirectResponse
    {
        if ($mesa->estado !== 'DISPONIBLE') {
            return back()->withErrors(['mesa' => 'Solo puedes eliminar una mesa que esté disponible (sin cuenta activa).']);
        }

        $mesa->delete();

        return redirect()->route('mesas.index')->with('status', 'Mesa eliminada.');
    }
}
