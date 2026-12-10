<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->words(3, true),
            'codigo' => fake()->unique()->bothify('PROD-####'),
            'descripcion' => fake()->sentence(8),
            'unidad_medida' => fake()->randomElement(['unidad', 'kilogramo', 'litro', 'caja']),
        ];
    }
}
