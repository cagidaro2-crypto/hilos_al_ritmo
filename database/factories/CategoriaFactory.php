<?php

namespace Database\Factories;

use App\Enums\ClasificacionMaterial;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->words(3, true),
            'clasificacion' => ClasificacionMaterial::Hilo,
        ];
    }
}
