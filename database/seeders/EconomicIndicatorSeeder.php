<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EconomicIndicator;

class EconomicIndicatorSeeder extends Seeder
{
    public function run(): void
    {
        EconomicIndicator::truncate();

        for ($i = 1; $i <= 250; $i++) {

            EconomicIndicator::create([

                'country_id' => $i,

                'gdp' => rand(50,30000),

                'inflation_rate' => rand(1,15),

                'interest_rate' => rand(1,12),

                'unemployment_rate' => rand(2,20),

                'data_year' => 2026

            ]);

        }
    }
}