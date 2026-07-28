@extends('layouts.app')

@section('content')

<div class="bg-gradient-to-r from-blue-600 to-cyan-500 rounded-xl shadow-lg p-8 text-white mb-6">

    <h1 class="text-4xl font-bold">

        🌦 Pemantauan Cuaca Global

    </h1>

    <p class="mt-3 text-blue-100 text-lg">

        Pantau kondisi cuaca berbagai negara secara real-time
        untuk mendukung analisis risiko rantai pasok.

    </p>

</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

    <!-- Sidebar -->
    <div class="lg:col-span-1">

        <div class="bg-white rounded-xl shadow border">

            <div class="p-5 border-b">

                <h2 class="text-lg font-bold text-blue-700">
                    🌍 Pilih Negara
                </h2>

            </div>

            <div class="p-5">

                <select id="countrySelect"
                    class="w-full border rounded-lg p-3">

                    <option value="">
                        -- Pilih Negara --
                    </option>

                    @foreach($countries as $country)

                        <option value="{{ $country->id }}">
                            {{ $country->name }}
                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div class="bg-white rounded-xl shadow border mt-5">

            <div class="p-5 border-b">

                <h2 class="font-bold">
                    🌦 Informasi Cuaca
                </h2>

                <p id="countryName" class="text-blue-700 mt-2 font-semibold">
                    -
                </p>

                <p id="weatherCondition" class="text-gray-500 text-sm">
                    -
                </p>

            </div>

            <div class="divide-y">

                <div class="flex justify-between p-4">
                    <span><i class="fas fa-temperature-half text-orange-500 mr-2"></i>Suhu</span>
                    <span id="temperature">-</span>
                </div>

                <div class="flex justify-between p-4">
                    <span><i class="fas fa-droplet text-blue-500 mr-2"></i>Kelembapan</span>
                    <span id="humidity">-</span>
                </div>

                <div class="flex justify-between p-4">
                    <span><i class="fas fa-wind text-cyan-500 mr-2"></i>Angin</span>
                    <span id="wind">-</span>
                </div>

                <div class="flex justify-between p-4">
                    <span><i class="fas fa-eye text-purple-500 mr-2"></i>Jarak Pandang</span>
                    <span id="visibility">-</span>
                </div>

                <div class="flex justify-between p-4">
                    <span><i class="fas fa-temperature-high text-red-500 mr-2"></i>Suhu Terasa</span>
                    <span id="feelsLike">-</span>
                </div>

                <div class="flex justify-between p-4">
                    <span><i class="fas fa-cloud-sun text-green-500 mr-2"></i>Kondisi</span>
                    <span id="condition">-</span>
                </div>

            </div>

            <div class="p-5 bg-blue-50 border-t">

                <h3 class="font-semibold">
                    Status Risiko
                </h3>

                <p id="weatherRisk"
                   class="mt-2 text-green-600 font-bold">

                    🟢 Menunggu Data

                </p>

            </div>

        </div>

    </div>

    <!-- Map -->

    <div class="lg:col-span-3">

        <div class="bg-white rounded-xl shadow border">

            <div class="p-5 border-b">

                <h2 class="text-lg font-bold">

                    🗺 Peta Monitoring Cuaca

                </h2>

            </div>

            <div id="map" style="height:650px;"></div>

        </div>

    </div>

</div>

        
   
<script>

document.addEventListener('DOMContentLoaded', function () {

    var map = L.map('map').setView([20, 0], 2);
let marker = L.marker([20,0]).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
document.getElementById('countrySelect').addEventListener('change', function () {

    let countryId = this.value;

    if(countryId == '') return;

    fetch('/weather/' + countryId)

    .then(response => response.json())

    .then(data => {

        let lat = data.coord.lat;
        let lon = data.coord.lon;

        map.setView([lat, lon], 6);

        marker.setLatLng([lat, lon]);

    });

});
});

</script>

@endsection
@push('scripts')
<script>

document.getElementById('countrySelect').addEventListener('change', function () {

    let countryId = this.value;

    if(countryId == '') return;

    fetch('/weather/data/' + countryId)

    .then(response => response.json())

    .then(data => {

        document.getElementById('temperature').innerHTML =
            data.main.temp + " °C";

        document.getElementById('humidity').innerHTML =
            data.main.humidity + " %";

        document.getElementById('wind').innerHTML =
            data.wind.speed + " m/s";

        document.getElementById('visibility').innerHTML =
            (data.visibility / 1000) + " km";

        document.getElementById('feelsLike').innerHTML =
            data.main.feels_like + " °C";

        document.getElementById('condition').innerHTML =
            data.weather[0].description;

        document.getElementById('countryName').innerHTML =
            data.name;

        document.getElementById('weatherCondition').innerHTML =
            data.weather[0].main;
            let weatherMain = data.weather[0].main;

let risk = document.getElementById('weatherRisk');

if (weatherMain === "Clear") {

    risk.className =
    "mt-3 inline-flex items-center px-4 py-2 rounded-full bg-green-100 text-green-700 font-semibold";

    risk.innerHTML =
    "🟢 Risiko Rendah";

}

else if (
    weatherMain === "Clouds" ||
    weatherMain === "Mist"
) {

    risk.className =
    "mt-3 inline-flex items-center px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-semibold";

    risk.innerHTML =
    "🟡 Risiko Sedang";

}

else {

    risk.className =
    "mt-3 inline-flex items-center px-4 py-2 rounded-full bg-red-100 text-red-700 font-semibold";

    risk.innerHTML =
    "🔴 Risiko Tinggi";

}

    });

});

</script>
@endpush