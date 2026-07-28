<?php

namespace App\Http\Controllers;

use App\Models\Country;

class CountryController extends Controller
{
    public function store()
    {
        Country::create([
            'name' => 'Indonesia',
            'currency' => 'IDR',
            'region' => 'Asia'
        ]);

        return "Data negara berhasil disimpan!";
    }

   public function index()
{
    $countries = Country::all();

    return view('countries.index', compact('countries'));
}
}