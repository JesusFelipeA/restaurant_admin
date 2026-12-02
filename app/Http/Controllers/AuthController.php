<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['usuario' => 'Usuario o contraseña incorrectos.'])
                ->onlyInput('usuario');
        }

        $usuario = Auth::user();

        if (! $usuario->activo || (! $usuario->esAdministrador() && ! $usuario->puedeAtenderMesas())) {
            Auth::logout();

            return back()
                ->withErrors(['usuario' => 'Tu usuario no tiene acceso a este sistema.'])
                ->onlyInput('usuario');
        }

        $request->session()->regenerate();

        if (! $usuario->esAdministrador()) {
            return redirect()->route('meseros.mesas');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
