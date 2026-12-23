<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'marko@plantaza.test'],
            ['name' => 'Marko Ilić', 'password' => Hash::make('password123'), 'role' => 'vlasnik']
        );

        User::firstOrCreate(
            ['email' => 'dragan@plantaza.test'],
            ['name' => 'Dragan Petrović', 'password' => Hash::make('password123'), 'role' => 'vlasnik']
        );

        User::firstOrCreate(
            ['email' => 'jovana@plantaza.test'],
            ['name' => 'Jovana Nikolić', 'password' => Hash::make('password123'), 'role' => 'radnik']
        );
    }
}
