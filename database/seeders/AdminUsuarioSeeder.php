<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Crea el primer usuario ADMINISTRADOR para poder entrar al panel.
 * Requiere que restaurant-api/database/seed.sql ya se haya ejecutado
 * (para que exista el rol ADMINISTRADOR en la tabla `roles`).
 *
 * Ejecutar con: php artisan db:seed --class=AdminUsuarioSeeder
 */
class AdminUsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdmin = Rol::where('nombre', 'ADMINISTRADOR')->first();

        if (! $rolAdmin) {
            $this->command->error('No existe el rol ADMINISTRADOR. Corre restaurant-api/database/seed.sql primero.');

            return;
        }

        Usuario::updateOrCreate(
            ['usuario' => 'admin'],
            [
                'nombre' => 'Administrador',
                'password_hash' => Hash::make('admin123'),
                'rol_id' => $rolAdmin->id,
                'activo' => true,
            ]
        );

        $this->command->info('Usuario admin / admin123 creado correctamente. Cámbialo después de tu primer login.');
    }
}
