<?php

namespace Database\Factories;

use App\Models\CategoriaDiseno;
use App\Models\Diseno;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Diseno>
 */
class DisenoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->bothify('DIS-#####'),
            'nombre' => fake()->words(3, true),
            'categoria_diseno_id' => CategoriaDiseno::factory(),
            'tecnica' => 'Trenzado',
            'precio_sugerido' => 12000,
        ];
    }
}
