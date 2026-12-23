<?php

namespace Tests\Feature;

use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseControllerTest extends TestCase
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

    // SU1: vlasnik unosi trosak
    public function test_owner_can_save_expense(): void
    {
        $owner = $this->makeUser('marko@test.com', 'vlasnik');
        $category = ExpenseCategory::create(['name' => 'Gorivo']);

        $response = $this->actingAs($owner)->post('/expenses', [
            'expense_date' => '2026-10-05',
            'amount' => 2500,
            'description' => 'Gorivo za traktor',
            'expense_category_id' => $category->id,
            'user_id' => $owner->id,
        ]);

        $response->assertRedirect('/expenses');
        $this->assertDatabaseHas('expenses', [
            'description' => 'Gorivo za traktor',
            'expense_category_id' => $category->id,
        ]);
    }

    // SU1, alternativni tok: iznos mora biti veci od 0
    public function test_expense_amount_must_be_greater_than_zero(): void
    {
        $owner = $this->makeUser('marko@test.com', 'vlasnik');
        $category = ExpenseCategory::create(['name' => 'Gorivo']);

        $response = $this->actingAs($owner)->post('/expenses', [
            'expense_date' => '2026-10-05',
            'amount' => 0,
            'expense_category_id' => $category->id,
            'user_id' => $owner->id,
        ]);

        $response->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('expenses', 0);
    }

    // radnik ne sme da vidi troskove
    public function test_worker_cannot_open_expenses(): void
    {
        $worker = $this->makeUser('jovana@test.com', 'radnik');

        $response = $this->actingAs($worker)->get('/expenses');

        $response->assertStatus(403);
    }

    // neprijavljen korisnik se salje na prijavu
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/expenses');

        $response->assertRedirect('/login');
    }
}
