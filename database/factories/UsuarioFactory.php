<?php

namespace Database\Factories;

use App\Models\Rol;
use App\Models\Sucursal;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    /**
     * Contraseña de todos los usuarios de prueba.
     */
    public const PASSWORD = 'Secreta1234';

    protected static ?string $passwordHash = null;

    /**
     * Define the model's default state.
     *
     * Por defecto es un mesero de una sucursal nueva.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'usuario' => fake()->unique()->userName(),
            'password_hash' => static::$passwordHash ??= Hash::make(self::PASSWORD),
            'rol_id' => fn () => self::rolId('MESERO'),
            'sucursal_id' => Sucursal::factory(),
            'activo' => true,
        ];
    }

    /**
     * Administrador general: sin sucursal, ve todas.
     */
    public function administradorGeneral(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol_id' => self::rolId('ADMINISTRADOR'),
            'sucursal_id' => null,
        ]);
    }

    /**
     * Administrador limitado a una sucursal.
     */
    public function administradorDe(Sucursal $sucursal): static
    {
        return $this->state(fn (array $attributes) => [
            'rol_id' => self::rolId('ADMINISTRADOR'),
            'sucursal_id' => $sucursal->id,
        ]);
    }

    public function meseroDe(Sucursal $sucursal): static
    {
        return $this->state(fn (array $attributes) => [
            'rol_id' => self::rolId('MESERO'),
            'sucursal_id' => $sucursal->id,
        ]);
    }

    public function inactivo(): static
    {
        return $this->state(fn (array $attributes) => ['activo' => false]);
    }

    /**
     * Busca o crea el rol: los nombres de rol son únicos.
     */
    protected static function rolId(string $nombre): int
    {
        return Rol::firstOrCreate(['nombre' => $nombre])->id;
    }
}
