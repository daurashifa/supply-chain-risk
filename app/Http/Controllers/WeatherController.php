<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Country;

class WeatherController extends Controller
{
  public function index()
    {
        $countries = Country::orderBy('name')->get();

        return view('weather.index', compact('countries'));
    }  
    public function getWeather($countryId)
{
    $country = Country::findOrFail($countryId);

    $apiKey = env('OPENWEATHER_API_KEY');

    $response = Http::get(
        'https://api.openweathermap.org/data/2.5/weather',
        [
            'lat' => $country->latitude,
            'lon' => $country->longitude,
            'appid' => $apiKey,
            'units' => 'metric'
        ]
    );

    if (!$response->successful()) {
        return response()->json([
            'error' => 'Gagal mengambil data cuaca'
        ], 500);
    }

    return response()->json($response->json());
}
}