<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ParcelFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'area_ha' => fake()->randomFloat(2, 0, 999999.99),
            'tree_count' => fake()->numberBetween(-10000, 10000),
        ];
    }
}
