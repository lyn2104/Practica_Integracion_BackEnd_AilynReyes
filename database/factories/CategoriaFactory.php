<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{

    protected $model = Categoria::class;
    
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->unique()->word(2, true),
            'descripcion' => $this->faker->sentence(),
            'activa' => $this->faker->boolean(80), // 80% de probabilidad de ser true
];
}
}
