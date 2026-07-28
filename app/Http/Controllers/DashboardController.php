<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Country;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $countries = Country::orderBy('name')->get();

        $totalCountries = Country::count();

        $selectedCountry = null;
        $weather = null;

        // Default World Bank values
        $gdp = 0;
        $inflation = 0;
        $population = 0;
        $export = 0;
        $import = 0;
        $isFavorited = false;

        if ($request->filled('country')) {

            $selectedCountry = Country::find($request->country);

            if ($selectedCountry) {

                /*
                |--------------------------------------------------------------------------
                | WEATHER API
                |--------------------------------------------------------------------------
                */

                try {

                    $response = Http::timeout(10)->get(
                        'https://api.openweathermap.org/data/2.5/weather',
                        [
                            'lat' => $selectedCountry->latitude,
                            'lon' => $selectedCountry->longitude,
                            'appid' => env('OPENWEATHER_API_KEY'),
                            'units' => 'metric'
                        ]
                    );

                    if ($response->successful()) {
                        $weather = $response->json();
                    }

                } catch (\Exception $e) {

                    $weather = null;

                }


                /*
                |--------------------------------------------------------------------------
                | WORLD BANK API
                |--------------------------------------------------------------------------
                */

                $countryCode = $selectedCountry->iso_code;

$worldBankCodes = [
    'ID' => 'IDN',
    'MY' => 'MYS',
    'SG' => 'SGP',
    'BN' => 'BRN',
    'TH' => 'THA',
    'PH' => 'PHL',
    'VN' => 'VNM',
    'KH' => 'KHM',
    'LA' => 'LAO',
    'MM' => 'MMR',

    'AU' => 'AUS',
    'JP' => 'JPN',
    'CN' => 'CHN',
    'KR' => 'KOR',
    'IN' => 'IND',

    'US' => 'USA',
    'CA' => 'CAN',
    'GB' => 'GBR',

    'DE' => 'DEU',
    'FR' => 'FRA',
    'IT' => 'ITA',
    'ES' => 'ESP',
    'NL' => 'NLD',
    'CH' => 'CHE',

    'BR' => 'BRA',
    'MX' => 'MEX',
    'AR' => 'ARG',
    'CL' => 'CHL',

    'SA' => 'SAU',
    'AE' => 'ARE',
    'TR' => 'TUR',
    'EG' => 'EGY',
];

$countryCode = $worldBankCodes[$countryCode] ?? $countryCode;
                

                /*
                |--------------------------------------------------------------------------
                | GDP
                |--------------------------------------------------------------------------
                */

                try {

                    $gdpResponse = Http::timeout(8)->get(
                        "https://api.worldbank.org/v2/country/{$countryCode}/indicator/NY.GDP.MKTP.CD",
                        [
                            'format' => 'json',
                            'per_page' => 10
                        ]
                    );

                    if (
                        $gdpResponse->successful() &&
                        isset($gdpResponse->json()[1])
                    ) {

                        $gdpData = collect($gdpResponse->json()[1])
                            ->firstWhere('value', '!=', null);

                        $gdp = $gdpData['value'] ?? 0;
                    }

                } catch (\Exception $e) {

                    $gdp = 0;

                }


                /*
                |--------------------------------------------------------------------------
                | INFLATION
                |--------------------------------------------------------------------------
                */

                try {

                    $inflationResponse = Http::timeout(8)->get(
                        "https://api.worldbank.org/v2/country/{$countryCode}/indicator/FP.CPI.TOTL.ZG",
                        [
                            'format' => 'json',
                            'per_page' => 10
                        ]
                    );

                    if (
                        $inflationResponse->successful() &&
                        isset($inflationResponse->json()[1])
                    ) {

                        $inflationData = collect($inflationResponse->json()[1])
                            ->firstWhere('value', '!=', null);

                        $inflation = $inflationData['value'] ?? 0;
                    }

                } catch (\Exception $e) {

                    $inflation = 0;

                }


                /*
                |--------------------------------------------------------------------------
                | POPULATION
                |--------------------------------------------------------------------------
                */

                try {

                    $populationResponse = Http::timeout(8)->get(
                        "https://api.worldbank.org/v2/country/{$countryCode}/indicator/SP.POP.TOTL",
                        [
                            'format' => 'json',
                            'per_page' => 10
                        ]
                    );

                    if (
                        $populationResponse->successful() &&
                        isset($populationResponse->json()[1])
                    ) {

                        $populationData = collect($populationResponse->json()[1])
                            ->firstWhere('value', '!=', null);

                        $population = $populationData['value'] ?? 0;
                    }

                } catch (\Exception $e) {

                    $population = 0;

                }


                /*
                |--------------------------------------------------------------------------
                | EXPORT
                |--------------------------------------------------------------------------
                */

                try {

                    $exportResponse = Http::timeout(8)->get(
                        "https://api.worldbank.org/v2/country/{$countryCode}/indicator/NE.EXP.GNFS.ZS",
                        [
                            'format' => 'json',
                            'per_page' => 10
                        ]
                    );

                    if (
                        $exportResponse->successful() &&
                        isset($exportResponse->json()[1])
                    ) {

                        $exportData = collect($exportResponse->json()[1])
                            ->firstWhere('value', '!=', null);

                        $export = $exportData['value'] ?? 0;
                    }

                } catch (\Exception $e) {

                    $export = 0;

                }


                /*
                |--------------------------------------------------------------------------
                | IMPORT
                |--------------------------------------------------------------------------
                */

                try {

                    $importResponse = Http::timeout(8)->get(
                        "https://api.worldbank.org/v2/country/{$countryCode}/indicator/NE.IMP.GNFS.ZS",
                        [
                            'format' => 'json',
                            'per_page' => 10
                        ]
                    );

                    if (
                        $importResponse->successful() &&
                        isset($importResponse->json()[1])
                    ) {

                        $importData = collect($importResponse->json()[1])
                            ->firstWhere('value', '!=', null);

                        $import = $importData['value'] ?? 0;
                    }

                } catch (\Exception $e) {

                    $import = 0;

                }

                $isFavorited = \App\Models\Favorite::where('country_id', $selectedCountry->id)->exists();
            }
        }

        return view('dashboard', compact(
            'countries',
            'totalCountries',
            'selectedCountry',
            'weather',
            'gdp',
            'inflation',
            'population',
            'export',
            'import',
            'isFavorited'
        ));
    }
}