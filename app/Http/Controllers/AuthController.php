<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_INTENTOS = 5;

    private const BLOQUEO_SEGUNDOS = 60;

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

        // Máximo 5 intentos fallidos por usuario + IP; después, bloqueo temporal.
        $throttleKey = Str::transliterate(Str::lower($credentials['usuario']).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_INTENTOS)) {
            $segundos = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['usuario' => "Demasiados intentos. Intenta de nuevo en {$segundos} segundos."])
                ->onlyInput('usuario');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, self::BLOQUEO_SEGUNDOS);

            return back()
                ->withErrors(['usuario' => 'Usuario o contraseña incorrectos.'])
                ->onlyInput('usuario');
        }

        RateLimiter::clear($throttleKey);

        $usuario = Auth::user();

        if (! $usuario->activo || (! $usuario->esAdministrador() && ! $usuario->puedeAtenderMesas())) {
            Auth::logout();

            return back()
                ->withErrors(['usuario' => 'Tu usuario no tiene acceso a este sistema.'])
                ->onlyInput('usuario');
        }

        if (! $usuario->trabajaEnSucursalActiva()) {
            Auth::logout();

            return back()
                ->withErrors(['usuario' => 'Tu sucursal está desactivada. Habla con el administrador.'])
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
