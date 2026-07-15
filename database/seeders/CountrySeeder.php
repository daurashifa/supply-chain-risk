<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(storage_path('app/countries.json'));

        $countries = json_decode($json, true);

        foreach ($countries as $country) {

            Country::updateOrCreate(
                [
                    'iso_code' => $country['iso2']
                ],
                [
                    'name' => $country['name'],
                    'capital' => $country['capital'],
                    'currency' => $country['currency'],
                    'currency_code' => $country['currency'],
                    'region' => $country['region'],
                    'subregion' => $country['subregion'],
                    'population' => $country['population'],
                    'latitude' => $country['latitude'],
                    'longitude' => $country['longitude'],
                    'flag_url' => null,
                ]
            );
        }

        $this->command->info('Data negara berhasil diimport!');
    }
}