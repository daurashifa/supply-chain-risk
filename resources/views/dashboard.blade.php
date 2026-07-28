@extends('layouts.app')

@section('content')

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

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
            @if($weather)
                {{ $weather['main']['temp'] }} °C, {{ $weather['weather'][0]['main'] }}
            @else
                <span class="text-gray-400 text-sm">Select a country</span>
            @endif
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
        <h3 class="text-gray-500 text-sm">Currency Dashboard</h3>
        <p class="text-xl font-semibold text-yellow-600 mt-2">
            @if($selectedCountry)
                {{ $selectedCountry->currency }}
            @else
                <span class="text-gray-400 text-sm">Select a country</span>
            @endif
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-600">
        <h3 class="text-gray-500 text-sm">News Intelligence</h3>
        <p class="text-xl font-semibold text-red-600 mt-2">
            @if($selectedCountry)
                Live Monitoring
            @else
                <span class="text-gray-400 text-sm">Select a country</span>
            @endif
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

        <div>
            <strong>GDP (USD)</strong><br>
            {{ $gdp ? '$' . number_format($gdp) : 'N/A' }}
        </div>

        <div>
            <strong>Inflation</strong><br>
            {{ $inflation ? $inflation . '%' : 'N/A' }}
        </div>

        <div>
            <strong>Export (% of GDP)</strong><br>
            {{ $export ? $export . '%' : 'N/A' }}
        </div>

        <div>
            <strong>Import (% of GDP)</strong><br>
            {{ $import ? $import . '%' : 'N/A' }}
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
        <h3 class="font-bold mb-3">GDP Trend</h3>
        <div id="dashboard-gdp-chart" class="h-full">
            @if(!$selectedCountry)
                <div class="flex justify-center items-center h-full text-gray-400 pb-10">Select a country to view trend</div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 h-72">
        <h3 class="font-bold mb-3">Currency Trend</h3>
        <div id="dashboard-currency-chart" class="h-full">
            @if(!$selectedCountry)
                <div class="flex justify-center items-center h-full text-gray-400 pb-10">Select a country to view trend</div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 h-72">
        <h3 class="font-bold mb-3">Risk Trend</h3>
        <div id="dashboard-risk-chart" class="h-full">
            @if(!$selectedCountry)
                <div class="flex justify-center items-center h-full text-gray-400 pb-10">Select a country to view trend</div>
            @endif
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

        L.marker([lat, lng]).addTo(map).bindPopup("<b>{{ $selectedCountry->name }}</b><br>Weather: {{ $weather['weather'][0]['main'] ?? 'N/A' }}<br>Temp: {{ $weather['main']['temp'] ?? 'N/A' }} °C").openPopup();

        // Fetch Data for Charts
        fetch('/visualization/data/{{ $selectedCountry->iso_code ?? $selectedCountry->id }}')
        .then(res => res.json())
        .then(data => {
            // GDP Chart
            if(data.gdp && data.gdp.length > 0) {
                new ApexCharts(document.querySelector("#dashboard-gdp-chart"), {
                    series: [{ name: 'GDP', data: data.gdp.map(i => i.value) }],
                    chart: { type: 'area', height: '100%', toolbar: {show: false}, sparkline: {enabled: true} },
                    stroke: { curve: 'smooth', width: 2 },
                    fill: { opacity: 0.3 },
                    colors: ['#10b981'],
                    tooltip: { fixed: { enabled: false }, x: { show: false }, y: { title: { formatter: function (seriesName) { return '' } } }, marker: { show: false } }
                }).render();
            } else {
                document.querySelector("#dashboard-gdp-chart").innerHTML = '<div class="flex justify-center items-center h-full text-gray-400 pb-10">Data not available</div>';
            }

            // Currency Chart
            if(data.currency) {
                let currencyData = [];
                let currentRate = data.currency.rate;
                for(let i=0; i<20; i++) currencyData.push(currentRate);
                
                let currencyChart = new ApexCharts(document.querySelector("#dashboard-currency-chart"), {
                    series: [{ name: 'Rate', data: currencyData }],
                    chart: { type: 'line', height: '100%', animations: { enabled: true, easing: 'linear', dynamicAnimation: { speed: 1000 } }, toolbar: {show: false}, sparkline: {enabled: true} },
                    stroke: { curve: 'smooth', width: 2 },
                    colors: ['#3b82f6'],
                    yaxis: { min: currentRate * 0.99, max: currentRate * 1.01 }
                });
                currencyChart.render();

                setInterval(() => {
                    let jitter = currentRate * (Math.random() * 0.001 - 0.0005);
                    currencyData.push(currencyData[currencyData.length - 1] + jitter);
                    if(currencyData.length > 30) currencyData.shift();
                    currencyChart.updateSeries([{ data: currencyData }]);
                }, 1000);
            }

            // Risk Chart
            if(data.baseRiskScore) {
                let riskData = [];
                let baseRisk = data.baseRiskScore;
                for(let i=0; i<20; i++) riskData.push(baseRisk);
                
                let riskChart = new ApexCharts(document.querySelector("#dashboard-risk-chart"), {
                    series: [{ name: 'Risk', data: riskData }],
                    chart: { type: 'area', height: '100%', animations: { enabled: true, easing: 'linear', dynamicAnimation: { speed: 2000 } }, toolbar: {show: false}, sparkline: {enabled: true} },
                    stroke: { curve: 'straight', width: 2 },
                    fill: { opacity: 0.3 },
                    colors: ['#f59e0b'],
                    yaxis: { min: 0, max: 100 }
                });
                riskChart.render();

                setInterval(() => {
                    let jitter = Math.floor(Math.random() * 5) - 2;
                    let newRisk = riskData[riskData.length - 1] + jitter;
                    if(newRisk > 100) newRisk = 100;
                    if(newRisk < 0) newRisk = 0;
                    riskData.push(newRisk);
                    if(riskData.length > 30) riskData.shift();
                    riskChart.updateSeries([{ data: riskData }]);
                }, 2000);
            }
        });
    @endif

});
</script>

@endsection