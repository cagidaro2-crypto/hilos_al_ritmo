<?php

namespace Database\Factories;

use App\Models\CategoriaDiseno;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CategoriaDiseno>
 */
class CategoriaDisenoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->words(3, true),
        ];
    }
}
