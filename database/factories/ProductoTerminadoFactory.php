<?php

namespace Database\Factories;

use App\Models\Diseno;
use App\Models\ProductoTerminado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductoTerminado>
 */
class ProductoTerminadoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('PRO-#####'),
            'diseno_id' => Diseno::factory(),
            'precio_venta' => 12000,
        ];
    }
}
