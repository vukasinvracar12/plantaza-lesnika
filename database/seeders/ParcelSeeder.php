<?php

namespace Database\Seeders;

use App\Models\Parcel;
use Illuminate\Database\Seeder;

class ParcelSeeder extends Seeder
{
    public function run(): void
    {
        Parcel::firstOrCreate(
            ['name' => 'Parcela 1'],
            ['area_ha' => 0.80, 'tree_count' => 450]
        );

        Parcel::firstOrCreate(
            ['name' => 'Parcela 2'],
            ['area_ha' => 0.50, 'tree_count' => 290]
        );
    }
}
