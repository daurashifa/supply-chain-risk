<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Country;

class CountrySyncController extends Controller
{
    public function sync()
{
    $response = Http::get('https://restcountries.com/v3.1/all?fields=name,currencies,region,capital,population,cca2,flags');

    return $response->json();
}
}