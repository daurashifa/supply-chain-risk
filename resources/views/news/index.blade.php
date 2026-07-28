@extends('layouts.app')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-700">
        📰 News Intelligence
    </h1>

    <p class="text-gray-500 mt-2">
        Berita terbaru mengenai supply chain, logistik, perdagangan, dan pengiriman internasional.
    </p>
    <div class="bg-white rounded-xl shadow p-5 mt-6 mb-8">

    <label class="block mb-2 font-semibold">
        🌍 Pilih Negara
    </label>

    <select
        id="countrySelect"
        class="w-full border rounded-lg p-3">

        <option value="">
            Semua Negara
        </option>

        @foreach($countries as $country)

            <option value="{{ $country->name }}">

                {{ $country->name }}

            </option>

        @endforeach

    </select>

</div>

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

    <div class="bg-white rounded-xl shadow p-5">

        <p class="text-gray-500">
            Total Berita
        </p>

        <h2 class="text-3xl font-bold text-blue-700">

            {{ count($news) }}

        </h2>

    </div>

    <div class="bg-white rounded-xl shadow p-5">

        <p class="text-gray-500">
            Kategori
        </p>

        <h2 class="text-xl font-bold">

            Supply Chain

        </h2>

    </div>

    <div class="bg-white rounded-xl shadow p-5">

        <p class="text-gray-500">
            Update
        </p>

        <h2 class="text-xl font-bold">

            {{ now()->format('d M Y') }}

        </h2>

    </div>

</div>
@if(count($news) > 0)

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

@foreach($news as $article)

<div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

    @if($article['urlToImage'])

        <img src="{{ $article['urlToImage'] }}"
             class="w-full h-52 object-cover">

    @else

        <div class="h-52 bg-gray-200 flex items-center justify-center">

            <i class="fas fa-newspaper text-5xl text-gray-400"></i>

        </div>

    @endif

    <div class="p-5">
<span class="inline-block bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full mb-3">

Supply Chain

</span>
        <h2 class="font-bold text-lg">

            {{ $article['title'] }}

        </h2>

        <p class="text-gray-500 text-sm mt-3">

            {{ \Illuminate\Support\Str::limit($article['description'],120) }}

        </p>

        <div class="mt-5 flex justify-between items-center">

           <div>

    <span class="text-xs text-gray-500">

        {{ $article['source']['name'] }}

    </span>

    <br>

    <span class="text-xs text-gray-400">

        {{ \Carbon\Carbon::parse($article['publishedAt'])->format('d M Y') }}

    </span>

</div>
            <a href="{{ $article['url'] }}"
               target="_blank"
               class="text-blue-600 font-semibold">

                Lihat Berita →

            </a>

        </div>

    </div>

</div>

@endforeach

</div>

@else

<div class="bg-red-100 text-red-700 rounded-lg p-5">

    Tidak ada berita yang berhasil diambil dari API.

</div>

@endif

@endsection
@push('scripts')

<script>

document.getElementById('countrySelect').addEventListener('change', function(){

    let country = this.value;

    if(country === ""){

        window.location = "/news";

    }else{

        window.location = "/news/" + country;

    }

});

</script>

@endpush