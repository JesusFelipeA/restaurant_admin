<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $sucursalId = $this->sucursalActivaId();

        $usuarios = Usuario::with(['rol', 'sucursal'])
            ->when($sucursalId !== null, fn ($query) => $query->where('sucursal_id', $sucursalId))
            ->orderBy('nombre')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('usuarios.create', $this->datosFormulario());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario'],
            'password' => ['required', 'string', Password::defaults()],
            'rol_id' => ['required', 'exists:roles,id'],
            'sucursal_id' => ['nullable', 'integer', 'exists:sucursales,id'],
        ]);

        Usuario::create([
            'nombre' => $data['nombre'],
            'usuario' => $data['usuario'],
            'password_hash' => Hash::make($data['password']),
            'rol_id' => $data['rol_id'],
            'sucursal_id' => $this->sucursalParaGuardar($request, (int) $data['rol_id']),
            'activo' => true,
        ]);

        return redirect()->route('usuarios.index')->with('status', 'Usuario creado correctamente.');
    }

    public function edit(Usuario $usuario): View
    {
        $this->autorizarSucursal($usuario->sucursal_id);

        return view('usuarios.edit', ['usuario' => $usuario] + $this->datosFormulario());
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $this->autorizarSucursal($usuario->sucursal_id);

        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario,'.$usuario->id],
            'password' => ['nullable', 'string', Password::defaults()],
            'rol_id' => ['required', 'exists:roles,id'],
            'sucursal_id' => ['nullable', 'integer', 'exists:sucursales,id'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $usuario->nombre = $data['nombre'];
        $usuario->usuario = $data['usuario'];
        $usuario->rol_id = $data['rol_id'];
        $usuario->sucursal_id = $this->sucursalParaGuardar($request, (int) $data['rol_id']);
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
        $this->autorizarSucursal($usuario->sucursal_id);

        if ($usuario->id === auth()->id()) {
            return back()->withErrors(['usuario' => 'No puedes desactivar tu propio usuario.']);
        }

        $usuario->update(['activo' => false]);

        return redirect()->route('usuarios.index')->with('status', 'Usuario desactivado.');
    }

    /**
     * Sucursal que se guarda en el usuario.
     *
     * - Un administrador de sucursal solo da de alta usuarios en la suya.
     * - Sin sucursal solo puede quedar un administrador (administrador general).
     */
    protected function sucursalParaGuardar(Request $request, int $rolId): ?int
    {
        $sucursalFija = $request->user()->sucursal_id;

        if ($sucursalFija !== null) {
            return $sucursalFija;
        }

        $sucursalId = $request->filled('sucursal_id') ? $request->integer('sucursal_id') : null;
        $esAdministrador = Rol::whereKey($rolId)->value('nombre') === 'ADMINISTRADOR';

        if ($sucursalId === null && ! $esAdministrador) {
            throw ValidationException::withMessages([
                'sucursal_id' => 'Elige la sucursal donde trabaja. Solo un administrador puede quedar sin sucursal (administrador general).',
            ]);
        }

        return $sucursalId;
    }

    /**
     * @return array{roles: Collection<int, Rol>, sucursales: Collection<int, Sucursal>, puedeElegirSucursal: bool}
     */
    protected function datosFormulario(): array
    {
        $sucursalFija = auth()->user()->sucursal_id;

        return [
            'roles' => Rol::orderBy('nombre')->get(),
            'sucursales' => Sucursal::query()
                ->when($sucursalFija !== null, fn ($query) => $query->whereKey($sucursalFija))
                ->orderBy('nombre')
                ->get(),
            'puedeElegirSucursal' => $sucursalFija === null,
        ];
    }
}
