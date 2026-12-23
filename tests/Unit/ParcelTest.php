<?php

namespace Tests\Unit;

use App\Models\Harvest;
use App\Models\Parcel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParcelTest extends TestCase
{
    use RefreshDatabase;

    // pravi korisnika koji unosi berbe
    private function makeUser(): User
    {
        return User::create([
            'name' => 'Test Korisnik',
            'email' => 'test@test.com',
            'password' => 'password123',
            'role' => 'vlasnik',
        ]);
    }

    public function test_yield_per_tree_is_total_harvest_divided_by_tree_count(): void
    {
        $user = $this->makeUser();
        $parcel = Parcel::create([
            'name' => 'Test parcela',
            'area_ha' => 1,
            'tree_count' => 100,
        ]);

        Harvest::create([
            'harvest_date' => '2026-09-10',
            'quantity_kg' => 300,
            'parcel_id' => $parcel->id,
            'user_id' => $user->id,
        ]);
        Harvest::create([
            'harvest_date' => '2026-09-20',
            'quantity_kg' => 200,
            'parcel_id' => $parcel->id,
            'user_id' => $user->id,
        ]);

        // 500 kg / 100 stabala = 5 kg po stablu
        $this->assertEquals(5, $parcel->yieldPerTree());
    }

    public function test_yield_per_tree_is_zero_when_there_is_no_harvest(): void
    {
        $parcel = Parcel::create([
            'name' => 'Prazna parcela',
            'area_ha' => 1,
            'tree_count' => 50,
        ]);

        $this->assertEquals(0, $parcel->yieldPerTree());
    }
}
