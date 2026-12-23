<?php

namespace Database\Factories;

use App\Models\Parcel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkLogFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'work_date' => fake()->date(),
            'work_type' => fake()->regexify('[A-Za-z0-9]{100}'),
            'description' => fake()->text(),
            'parcel_id' => Parcel::factory(),
            'user_id' => User::factory(),
        ];
    }
}
