<?php

namespace Database\Factories;

use App\Models\Parcel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class HarvestFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'harvest_date' => fake()->date(),
            'quantity_kg' => fake()->randomFloat(2, 0, 99999999.99),
            'parcel_id' => Parcel::factory(),
            'user_id' => User::factory(),
        ];
    }
}
