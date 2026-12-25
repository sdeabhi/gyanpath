<?php

namespace Database\Seeders\India;

use Illuminate\Database\Seeder;

class StateGKSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            IndiaStateSeeder::class,
            UnionTerritorySeeder::class,
        ]);
    }
}
