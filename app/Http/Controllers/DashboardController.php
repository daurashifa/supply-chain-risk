<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Country;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $countries = Country::orderBy('name')->get();

        $totalCountries = Country::count();

        $selectedCountry = null;

        if ($request->filled('country')) {
            $selectedCountry = Country::find($request->country);
        }

        return view('dashboard', compact(
            'countries',
            'totalCountries',
            'selectedCountry'
        ));
    }
}