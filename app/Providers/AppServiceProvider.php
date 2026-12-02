<?php

namespace App\Providers;

use App\Services\SucursalActiva;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Una instancia por petición: la sucursal activa se resuelve una sola vez.
        $this->app->scoped(SucursalActiva::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Regla única para Password::defaults(): mínimo 10 caracteres,
        // con letras y números.
        Password::defaults(fn () => Password::min(10)->letters()->numbers());
    }
}
