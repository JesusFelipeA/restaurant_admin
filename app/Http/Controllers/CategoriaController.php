<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('productos')->orderBy('orden')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:50', 'unique:categorias,nombre'],
            'orden' => ['required', 'integer', 'min:0'],
        ]);

        Categoria::create($data);

        return redirect()->route('categorias.index')->with('status', 'Categoría creada correctamente.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:50', 'unique:categorias,nombre,' . $categoria->id],
            'orden' => ['required', 'integer', 'min:0'],
        ]);

        $categoria->update($data);

        return redirect()->route('categorias.index')->with('status', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->productos()->exists()) {
            return back()->withErrors(['categoria' => 'No puedes eliminar una categoría con productos asociados.']);
        }

        $categoria->delete();

        return redirect()->route('categorias.index')->with('status', 'Categoría eliminada.');
    }
}
