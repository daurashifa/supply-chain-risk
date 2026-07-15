@extends('layouts.app')

@section('content')

<h2 class="text-3xl font-bold text-gray-800 mb-6">
    Dashboard Overview
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
        <h3 class="text-gray-500 text-sm">Total Countries</h3>
        <p class="text-4xl font-bold text-blue-700 mt-2">
    {{ $totalCountries }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-600">
        <h3 class="text-gray-500 text-sm">Weather Monitoring</h3>
        <p class="text-xl font-semibold text-green-600 mt-2">
            Coming Soon
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
        <h3 class="text-gray-500 text-sm">Currency Dashboard</h3>
        <p class="text-xl font-semibold text-yellow-600 mt-2">
            Coming Soon
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-600">
        <h3 class="text-gray-500 text-sm">News Intelligence</h3>
        <p class="text-xl font-semibold text-red-600 mt-2">
            Coming Soon
        </p>
    </div>

</div>


<div class="bg-white rounded-xl shadow p-6 mb-8">

    <h3 class="text-xl font-bold mb-4">
        Select Country
    </h3>

    <form method="GET" action="{{ route('dashboard') }}">

        <select
            name="country"
            onchange="this.form.submit()"
            class="w-full border rounded-lg p-3">

            <option value="">-- Select Country --</option>

            @foreach($countries as $country)

                <option
                    value="{{ $country->id }}"
                    {{ request('country') == $country->id ? 'selected' : '' }}>

                    {{ $country->name }}

                </option>

            @endforeach

        </select>

    </form>

</div>
@if($selectedCountry)

<div class="bg-white rounded-xl shadow p-6 mb-8">

    <h3 class="text-xl font-bold mb-4">
        Country Information
    </h3>

    <div class="grid grid-cols-2 gap-4">

        <div>
            <strong>Country</strong><br>
            {{ $selectedCountry->name }}
        </div>

        <div>
            <strong>Capital</strong><br>
            {{ $selectedCountry->capital ?? '-' }}
        </div>

        <div>
            <strong>Region</strong><br>
            {{ $selectedCountry->region }}
        </div>

        <div>
            <strong>Subregion</strong><br>
            {{ $selectedCountry->subregion ?? '-' }}
        </div>

        <div>
            <strong>Population</strong><br>
            {{ number_format($selectedCountry->population) }}
        </div>

        <div>
            <strong>Currency</strong><br>
            {{ $selectedCountry->currency }}
        </div>

    </div>

</div>

@endif

<div class="bg-white rounded-xl shadow p-6 mb-8">

    <h3 class="text-xl font-bold mb-4">
        Global Weather Map
    </h3>

   <div id="map" style="height:500px; width:100%; border-radius:12px;"></div>

</div>



<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="bg-white rounded-xl shadow p-6 h-72">

        <h3 class="font-bold mb-3">

            GDP Trend

        </h3>

        <div class="flex justify-center items-center h-full text-gray-400">

            Chart Coming Soon

        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6 h-72">

        <h3 class="font-bold mb-3">

            Currency Trend

        </h3>

        <div class="flex justify-center items-center h-full text-gray-400">

            Chart Coming Soon

        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6 h-72">

        <h3 class="font-bold mb-3">

            Risk Trend

        </h3>

        <div class="flex justify-center items-center h-full text-gray-400">

            Chart Coming Soon

        </div>

    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {

    @if($selectedCountry)

        var lat = {{ $selectedCountry->latitude }};
        var lng = {{ $selectedCountry->longitude }};
        var zoom = 5;

    @else

        var lat = 20;
        var lng = 0;
        var zoom = 2;

    @endif

    var map = L.map('map').setView([lat, lng], zoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    @if($selectedCountry)

        L.marker([lat, lng]).addTo(map);

    @endif

});
</script>

@endsection