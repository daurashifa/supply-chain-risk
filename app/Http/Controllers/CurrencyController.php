<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CurrencyController extends Controller
{
    public function index()
{
    $response = Http::get('https://open.er-api.com/v6/latest/USD');

    if ($response->successful()) {

        $currency = $response->json();

        return view('currency.index', compact('currency'));

    }

    return view('currency.index', [
        'currency' => null
    ]);
}

public function convert(Request $request)
{
    $amount = $request->amount;
    $from   = $request->from;
    $to     = $request->to;

    $response = Http::get("https://open.er-api.com/v6/latest/$from");

    if ($response->successful()) {

        $data = $response->json();

        $rate = $data['rates'][$to];

        $result = $amount * $rate;

        return back()->with('result', [
            'amount' => $amount,
            'from'   => $from,
            'to'     => $to,
            'result' => $result
        ]);
    }

    return back();
}

       
    }
