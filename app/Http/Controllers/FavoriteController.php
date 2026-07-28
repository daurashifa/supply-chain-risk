<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Country;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('country')->get();
        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id'
        ]);

        $favorite = Favorite::where('country_id', $request->country_id)->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Favorite::create(['country_id' => $request->country_id]);
            return response()->json(['status' => 'added']);
        }
    }
}