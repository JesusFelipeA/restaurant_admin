<?php

namespace Database\Factories;

use App\Models\Orden;
use App\Models\Pago;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pago>
 */
class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Toma la mesa y el mesero de la orden pagada.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'orden_id' => Orden::factory()->pagada(),
            'mesa_id' => fn (array $attributes) => Orden::find($attributes['orden_id'])->mesa_id,
            'mesero_id' => fn (array $attributes) => Orden::find($attributes['orden_id'])->mesero_id,
            'total' => 100,
            'metodo_pago' => 'EFECTIVO',
            'monto_recibido' => 100,
            'cambio' => 0,
            'fecha_hora' => now(),
        ];
    }

    public function tarjeta(): static
    {
        return $this->state(fn (array $attributes) => [
            'metodo_pago' => 'TARJETA',
            'monto_recibido' => null,
            'cambio' => null,
        ]);
    }
}
