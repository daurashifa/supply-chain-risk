<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

class VisualizationController extends Controller
{
    public function index(Request $request)
    {
        $country = $request->country ?? "ID";
        $countries = Country::orderBy('name')->get();
        
        $countryModel = Country::where('iso_code', $country)
            ->orWhere('id', $country)
            ->first();
            
        $countryName = $countryModel ? $countryModel->name : $country;

        return view('visualization.index', compact('countries', 'country', 'countryName'));
    }

    public function getTrendData($country)
    {
        $countryModel = Country::where('iso_code', $country)
            ->orWhere('id', $country)
            ->first();

        $code = $countryModel ? ($countryModel->iso_code ?? $country) : $country;
        $currencyCode = $countryModel ? ($countryModel->currency_code ?? $countryModel->currency ?? 'USD') : 'USD';

        $responses = Http::pool(fn (Pool $pool) => [
            $pool->as('gdp')->get("https://api.worldbank.org/v2/country/$code/indicator/NY.GDP.MKTP.CD?format=json&per_page=20"),
            $pool->as('inflation')->get("https://api.worldbank.org/v2/country/$code/indicator/FP.CPI.TOTL.ZG?format=json&per_page=20"),
            $pool->as('currency')->get("https://open.er-api.com/v6/latest/USD")
        ]);

        // Process GDP Data (Last 10 available years)
        $gdpData = $responses['gdp']->json()[1] ?? [];
        $gdpTrend = collect($gdpData)
            ->filter(fn($item) => !is_null($item['value']))
            ->map(fn($item) => [
                'year' => $item['date'],
                'value' => $item['value']
            ])
            ->sortBy('year')
            ->values()
            ->take(-10)
            ->values();

        // Process Inflation Data (Last 10 available years)
        $inflationData = $responses['inflation']->json()[1] ?? [];
        $inflationTrend = collect($inflationData)
            ->filter(fn($item) => !is_null($item['value']))
            ->map(fn($item) => [
                'year' => $item['date'],
                'value' => round($item['value'], 2)
            ])
            ->sortBy('year')
            ->values()
            ->take(-10)
            ->values();

        // Current Currency Rate
        $exchangeRateUsd = 1;
        if (isset($responses['currency']) && $responses['currency']->successful()) {
            $rates = $responses['currency']->json()['rates'] ?? [];
            $exchangeRateUsd = $rates[$currencyCode] ?? 1;
        }

        // Base Risk calculation for the current real-time gauge
        $latestGdp = $gdpTrend->last()['value'] ?? 0;
        $latestInflation = $inflationTrend->last()['value'] ?? 0;
        
        $baseRiskScore = 30; // base risk
        if ($latestInflation > 8) $baseRiskScore += 40;
        elseif ($latestInflation > 4) $baseRiskScore += 20;
        
        if ($latestGdp > 0 && $latestGdp < 100000000000) $baseRiskScore += 20;
        
        if ($baseRiskScore > 100) $baseRiskScore = 95; // Cap at 95

        return response()->json([
            'gdp' => $gdpTrend,
            'inflation' => $inflationTrend,
            'currency' => [
                'code' => $currencyCode,
                'rate' => $exchangeRateUsd
            ],
            'baseRiskScore' => $baseRiskScore
        ]);
    }
}
