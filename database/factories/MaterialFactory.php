<?php

namespace Database\Factories;

use App\Enums\UnidadBase;
use App\Enums\UnidadMedida;
use App\Models\Categoria;
use App\Models\Color;
use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('MAT-#####'),
            'nombre' => fake()->words(3, true),
            'categoria_id' => Categoria::factory(),
            'color_id' => Color::factory(),
            'unidad_base' => UnidadBase::Centimetro,
            'unidad_compra' => UnidadMedida::Metro,
            'stock_minimo' => 100,
            'precio_compra' => 500,
        ];
    }
}
