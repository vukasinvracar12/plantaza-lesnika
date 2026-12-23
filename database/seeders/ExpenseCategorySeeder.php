<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        ExpenseCategory::firstOrCreate(['name' => 'Đubrivo']);
        ExpenseCategory::firstOrCreate(['name' => 'Gorivo']);
        ExpenseCategory::firstOrCreate(['name' => 'Oprema']);
    }
}
