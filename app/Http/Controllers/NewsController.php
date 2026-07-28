<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Country;

class NewsController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('name')->get();
        $apiKey = env('NEWS_API_KEY');

        $response = Http::get('https://newsapi.org/v2/everything', [
            'q' => 'logistics OR trade OR shipping OR economy',
            'language' => 'en',
            'sortBy' => 'publishedAt',
            'pageSize' => 12,
            'searchIn' => 'title,description',
            'apiKey' => $apiKey,
        ]);

        $news = [];

        if ($response->successful()) {
            $news = $response->json()['articles'];
        }

        return view('news.index', compact('news', 'countries'));
    }

    public function countryNews($country)
    {
        $countries = Country::orderBy('name')->get();
        $apiKey = env('NEWS_API_KEY');

        $keyword = '"' . $country . '" AND (logistics OR trade OR shipping OR economy)';

        $response = Http::get('https://newsapi.org/v2/everything', [
            'q' => $keyword,
            'language' => 'en',
            'sortBy' => 'publishedAt',
            'pageSize' => 12,
            'searchIn' => 'title,description',
            'apiKey' => $apiKey,
        ]);

    $news = [];

    if ($response->successful()) {

        $news = $response->json()['articles'];

    }

    return view('news.index', compact('news', 'countries'));
}
}