<?php

namespace Database\Factories;

use App\Models\Mesa;
use App\Models\Orden;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Orden>
 */
class OrdenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mesa_id' => Mesa::factory(),
            'mesero_id' => Usuario::factory(),
            'estado' => 'ABIERTA',
            'subtotal' => 0,
            'total' => 0,
        ];
    }

    public function cuentaSolicitada(): static
    {
        return $this->state(fn (array $attributes) => ['estado' => 'CUENTA_SOLICITADA']);
    }

    public function pagada(): static
    {
        return $this->state(fn (array $attributes) => ['estado' => 'PAGADA']);
    }
}
