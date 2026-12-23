<?php

namespace Tests\Unit;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    // pravi korisnika sa zadatom ulogom
    private function makeUser(string $email, string $role): User
    {
        return User::create([
            'name' => 'Test Korisnik',
            'email' => $email,
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    // pravi trosak zadatog iznosa
    private function makeExpense(User $user, float $amount): Expense
    {
        $category = ExpenseCategory::create(['name' => 'Test kategorija']);

        return Expense::create([
            'expense_date' => '2026-10-05',
            'amount' => $amount,
            'expense_category_id' => $category->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_share_per_owner_with_two_owners(): void
    {
        $marko = $this->makeUser('marko@test.com', 'vlasnik');
        $this->makeUser('dragan@test.com', 'vlasnik');

        $expense = $this->makeExpense($marko, 6000);

        $this->assertEquals(3000, $expense->sharePerOwner());
    }

    public function test_share_per_owner_is_rounded_to_two_decimals(): void
    {
        $marko = $this->makeUser('marko@test.com', 'vlasnik');
        $this->makeUser('dragan@test.com', 'vlasnik');
        $this->makeUser('petar@test.com', 'vlasnik');

        $expense = $this->makeExpense($marko, 1000);

        $this->assertEquals(333.33, $expense->sharePerOwner());
    }

    public function test_worker_is_not_counted_as_owner(): void
    {
        $marko = $this->makeUser('marko@test.com', 'vlasnik');
        $this->makeUser('jovana@test.com', 'radnik');

        $expense = $this->makeExpense($marko, 5000);

        // samo jedan vlasnik, radnik se ne racuna
        $this->assertEquals(5000, $expense->sharePerOwner());
    }
}
