<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Port;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('name')->get();

        return view('ports.index', compact('countries'));
    }

   public function getPorts($country)
{
    $ports = Port::where('country', $country)
        ->select(
            'main_port_name',
            'country',
            'latitude',
            'longitude',
            'unlocode'
        )
        ->get();

    return response()->json([
        'total' => $ports->count(),
        'ports' => $ports
    ]);
}
}