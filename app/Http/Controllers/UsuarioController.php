<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = Usuario::with('rol')->orderBy('nombre')->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        $roles = Rol::orderBy('nombre')->get();

        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario'],
            'password' => ['required', 'string', Password::defaults()],
            'rol_id' => ['required', 'exists:roles,id'],
        ]);

        Usuario::create([
            'nombre' => $data['nombre'],
            'usuario' => $data['usuario'],
            'password_hash' => Hash::make($data['password']),
            'rol_id' => $data['rol_id'],
            'activo' => true,
        ]);

        return redirect()->route('usuarios.index')->with('status', 'Usuario creado correctamente.');
    }

    public function edit(Usuario $usuario): View
    {
        $roles = Rol::orderBy('nombre')->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario,' . $usuario->id],
            'password' => ['nullable', 'string', Password::defaults()],
            'rol_id' => ['required', 'exists:roles,id'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $usuario->nombre = $data['nombre'];
        $usuario->usuario = $data['usuario'];
        $usuario->rol_id = $data['rol_id'];
        $usuario->activo = $request->boolean('activo');

        if (! empty($data['password'])) {
            $usuario->password_hash = Hash::make($data['password']);
        }

        $usuario->save();

        // Si el admin cambió su propia contraseña, se actualiza el usuario de la
        // sesión actual para que solo se cierren sus OTRAS sesiones, no esta.
        if ($usuario->is($request->user())) {
            Auth::setUser($usuario);
        }

        return redirect()->route('usuarios.index')->with('status', 'Usuario actualizado correctamente.');
    }

    /** No se elimina físicamente: se desactiva, para conservar el historial de ventas. */
    public function destroy(Usuario $usuario): RedirectResponse
    {
        if ($usuario->id === auth()->id()) {
            return back()->withErrors(['usuario' => 'No puedes desactivar tu propio usuario.']);
        }

        $usuario->update(['activo' => false]);

        return redirect()->route('usuarios.index')->with('status', 'Usuario desactivado.');
    }
}
