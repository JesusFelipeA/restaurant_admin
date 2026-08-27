<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(): View
    {
        $productos = Producto::with('categoria')->orderBy('categoria_id')->orderBy('nombre')->get();

        return view('productos.index', compact('productos'));
    }

    public function create(): View
    {
        $categorias = Categoria::orderBy('orden')->get();

        return view('productos.create', compact('categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        Producto::create($data);

        return redirect()->route('productos.index')->with('status', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto): View
    {
        $categorias = Categoria::orderBy('orden')->get();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $data = $this->validateData($request);

        $producto->update($data);

        return redirect()->route('productos.index')->with('status', 'Producto actualizado correctamente.');
    }

    /** No se elimina físicamente: se desactiva, para no romper ventas históricas. */
    public function destroy(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => false]);

        return redirect()->route('productos.index')->with('status', 'Producto desactivado.');
    }

    public function activar(Producto $producto): RedirectResponse
    {
        $producto->update(['activo' => true]);

        return redirect()->route('productos.index')->with('status', 'Producto reactivado.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:100'],
            'precio' => ['required', 'numeric', 'min:0'],
            'tipo' => ['required', 'in:UNIDAD,PESO'],
            'unidad_medida' => ['nullable', 'string', 'max:20'],
            'activo' => ['sometimes', 'boolean'],
        ]);
    }
}
