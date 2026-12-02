<?php

namespace Database\Factories;

use App\Models\Mesa;
use App\Models\Sucursal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mesa>
 */
class MesaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sucursal_id' => Sucursal::factory(),
            'numero' => fake()->unique()->numberBetween(1, 500),
            'capacidad' => 4,
            'estado' => 'DISPONIBLE',
        ];
    }

    public function ocupada(): static
    {
        return $this->state(fn (array $attributes) => ['estado' => 'OCUPADA']);
    }
}
