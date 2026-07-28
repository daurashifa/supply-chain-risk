<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $country = $request->country ?? "ID";
        $countries = Country::orderBy('name')->get();

        $c1Code = $request->c1 ?? "DE";
        $c2Code = $request->c2 ?? "AU";

        $analytics = $this->getAnalyticsData($country);
        $comparison = $this->getComparisonData($c1Code, $c2Code);

        return view('analytics.index', array_merge([
            'countries' => $countries,
            'country' => $country,
            'c1Code' => $c1Code,
            'c2Code' => $c2Code,
            'comparison' => $comparison,
        ], $analytics));
    }

    public function getData($country)
    {
        $analytics = $this->getAnalyticsData($country);
        return response()->json($analytics);
    }

    public function compare($c1, $c2)
    {
        $data = $this->getComparisonData($c1, $c2);
        return response()->json($data);
    }

    private function getComparisonData($c1Code, $c2Code)
    {
        $c1Data = $this->getCountryDetails($c1Code);
        $c2Data = $this->getCountryDetails($c2Code);

        // Calculate comparison highlights
        $gdpWinner = $c1Data['gdpValue'] > $c2Data['gdpValue'] ? 'c1' : ($c2Data['gdpValue'] > $c1Data['gdpValue'] ? 'c2' : 'equal');
        $inflationWinner = $c1Data['inflationValue'] < $c2Data['inflationValue'] ? 'c1' : ($c2Data['inflationValue'] < $c1Data['inflationValue'] ? 'c2' : 'equal');
        $populationWinner = $c1Data['populationValue'] > $c2Data['populationValue'] ? 'c1' : ($c2Data['populationValue'] > $c1Data['populationValue'] ? 'c2' : 'equal');
        $exportWinner = $c1Data['exportValue'] > $c2Data['exportValue'] ? 'c1' : ($c2Data['exportValue'] > $c1Data['exportValue'] ? 'c2' : 'equal');
        $importWinner = $c1Data['importValue'] > $c2Data['importValue'] ? 'c1' : ($c2Data['importValue'] > $c1Data['importValue'] ? 'c2' : 'equal');
        $riskWinner = $c1Data['riskScore'] < $c2Data['riskScore'] ? 'c1' : ($c2Data['riskScore'] < $c1Data['riskScore'] ? 'c2' : 'equal');

        // Cross currency rate
        $crossRate = null;
        if ($c1Data['exchangeRateUsd'] > 0 && $c2Data['exchangeRateUsd'] > 0) {
            $rate = $c2Data['exchangeRateUsd'] / $c1Data['exchangeRateUsd'];
            $crossRate = "1 {$c1Data['currencyCode']} = " . number_format($rate, 2, ',', '.') . " {$c2Data['currencyCode']}";
        }

        return [
            'c1' => $c1Data,
            'c2' => $c2Data,
            'highlights' => [
                'gdpWinner' => $gdpWinner,
                'inflationWinner' => $inflationWinner,
                'populationWinner' => $populationWinner,
                'exportWinner' => $exportWinner,
                'importWinner' => $importWinner,
                'riskWinner' => $riskWinner,
                'crossRate' => $crossRate
            ]
        ];
    }

    private function getAnalyticsData($country)
    {
        return $this->getCountryDetails($country);
    }

    private function getCountryDetails($countryCode)
    {
        $countryModel = Country::where('iso_code', $countryCode)
            ->orWhere('id', $countryCode)
            ->first();

        $code = $countryModel ? ($countryModel->iso_code ?? $countryCode) : $countryCode;
        $name = $countryModel ? $countryModel->name : $countryCode;
        $currencyCode = $countryModel ? ($countryModel->currency_code ?? $countryModel->currency ?? 'USD') : 'USD';
        $lat = $countryModel ? $countryModel->latitude : null;
        $lon = $countryModel ? $countryModel->longitude : null;
        $region = $countryModel ? ($countryModel->region ?? 'Global') : 'Global';
        $capital = $countryModel ? ($countryModel->capital ?? '-') : '-';

        $responses = Http::pool(fn (Pool $pool) => [
            $pool->as('gdp')->get("https://api.worldbank.org/v2/country/$code/indicator/NY.GDP.MKTP.CD?format=json"),
            $pool->as('inflation')->get("https://api.worldbank.org/v2/country/$code/indicator/FP.CPI.TOTL.ZG?format=json"),
            $pool->as('population')->get("https://api.worldbank.org/v2/country/$code/indicator/SP.POP.TOTL?format=json"),
            $pool->as('export')->get("https://api.worldbank.org/v2/country/$code/indicator/NE.EXP.GNFS.ZS?format=json"),
            $pool->as('import')->get("https://api.worldbank.org/v2/country/$code/indicator/NE.IMP.GNFS.ZS?format=json"),
            $pool->as('currency')->get("https://open.er-api.com/v6/latest/USD"),
            $pool->as('weather')->get("https://api.open-meteo.com/v1/forecast?latitude=" . ($lat ?? 0) . "&longitude=" . ($lon ?? 0) . "&current_weather=true"),
        ]);

        $gdpValue = collect($responses['gdp']->json()[1] ?? [])
            ->firstWhere('value', '!=', null)['value'] ?? 0;

        $inflationValue = collect($responses['inflation']->json()[1] ?? [])
            ->firstWhere('value', '!=', null)['value'] ?? 0;

        $populationValue = collect($responses['population']->json()[1] ?? [])
            ->firstWhere('value', '!=', null)['value'] ?? 0;

        $exportValue = collect($responses['export']->json()[1] ?? [])
            ->firstWhere('value', '!=', null)['value'] ?? 0;

        $importValue = collect($responses['import']->json()[1] ?? [])
            ->firstWhere('value', '!=', null)['value'] ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Risk Scoring
        |--------------------------------------------------------------------------
        */
        $riskScore = 0;

        // Inflasi
        if ($inflationValue > 8) {
            $riskScore += 40;
        } elseif ($inflationValue > 4) {
            $riskScore += 20;
        }

        // Export
        if ($exportValue < 20) {
            $riskScore += 30;
        }

        // GDP
        if ($gdpValue < 100000000000) {
            $riskScore += 30;
        }

        // Risk Level
        if ($riskScore >= 70) {
            $riskStatus = "HIGH";
        } elseif ($riskScore >= 40) {
            $riskStatus = "MEDIUM";
        } else {
            $riskStatus = "LOW";
        }

        // Weather
        $weatherTemp = 'N/A';
        $weatherCondition = '🌤️ N/A';
        if (isset($responses['weather']) && $responses['weather']->successful()) {
            $cw = $responses['weather']->json()['current_weather'] ?? [];
            if (isset($cw['temperature'])) {
                $weatherTemp = round($cw['temperature'], 1) . '°C';
                $weatherCondition = $this->parseWeatherCode($cw['weathercode'] ?? 0);
            }
        }

        // Currency Rate against USD
        $exchangeRateUsd = 1;
        if (isset($responses['currency']) && $responses['currency']->successful()) {
            $rates = $responses['currency']->json()['rates'] ?? [];
            $exchangeRateUsd = $rates[$currencyCode] ?? 1;
        }

        return [
            'code' => $code,
            'name' => $name,
            'capital' => $capital,
            'region' => $region,

            'gdpValue' => $gdpValue,
            'gdpFormatted' => number_format($gdpValue, 0, ',', '.') . ' USD',

            'inflationValue' => $inflationValue,
            'inflationFormatted' => number_format($inflationValue, 2) . '%',

            'populationValue' => $populationValue,
            'populationFormatted' => number_format($populationValue, 0, ',', '.'),

            'exportValue' => $exportValue,
            'exportFormatted' => number_format($exportValue, 2) . '%',

            'importValue' => $importValue,
            'importFormatted' => number_format($importValue, 2) . '%',

            'riskScore' => $riskScore,
            'riskStatus' => $riskStatus,

            'weatherTemp' => $weatherTemp,
            'weatherCondition' => $weatherCondition,

            'currencyCode' => $currencyCode,
            'exchangeRateUsd' => $exchangeRateUsd,
            'currencyFormatted' => "1 USD = " . number_format($exchangeRateUsd, 2, ',', '.') . " " . $currencyCode,
        ];
    }

    private function parseWeatherCode($code)
    {
        if ($code == 0) return '☀️ Clear Sky';
        if (in_array($code, [1, 2, 3])) return '⛅ Partly Cloudy';
        if (in_array($code, [45, 48])) return '🌫️ Foggy';
        if (in_array($code, [51, 53, 55, 56, 57, 61, 63, 65, 66, 67])) return '🌧️ Rain';
        if (in_array($code, [71, 73, 75, 77])) return '❄️ Snow';
        if (in_array($code, [80, 81, 82])) return '🌦️ Showers';
        if (in_array($code, [95, 96, 99])) return '🌩️ Thunderstorm';
        return '🌤️ Clear';
    }
}