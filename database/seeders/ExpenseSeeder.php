<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $marko = User::where('email', 'marko@plantaza.test')->first();
        $dragan = User::where('email', 'dragan@plantaza.test')->first();

        $djubrivo = ExpenseCategory::where('name', 'Đubrivo')->first();
        $gorivo = ExpenseCategory::where('name', 'Gorivo')->first();
        $oprema = ExpenseCategory::where('name', 'Oprema')->first();

        Expense::create([
            'expense_date' => '2026-10-05',
            'amount' => 6000,
            'description' => 'Đubrivo za parcelu 1',
            'expense_category_id' => $djubrivo->id,
            'user_id' => $marko->id,
        ]);

        Expense::create([
            'expense_date' => '2026-10-12',
            'amount' => 3500,
            'description' => 'Gorivo za traktor',
            'expense_category_id' => $gorivo->id,
            'user_id' => $dragan->id,
        ]);

        Expense::create([
            'expense_date' => '2026-10-20',
            'amount' => 8000,
            'description' => 'Makaze za orezivanje',
            'expense_category_id' => $oprema->id,
            'user_id' => $marko->id,
        ]);
    }
}
