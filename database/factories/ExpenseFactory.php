<?php

namespace Database\Factories;

use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'expense_date' => fake()->date(),
            'amount' => fake()->randomFloat(2, 0, 99999999.99),
            'description' => fake()->text(),
            'status' => fake()->regexify('[A-Za-z0-9]{20}'),
            'expense_category_id' => ExpenseCategory::factory(),
            'user_id' => User::factory(),
        ];
    }
}
