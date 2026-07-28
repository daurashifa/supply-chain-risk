@extends('layouts.app')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-700">
        ⚓ Port Location Dashboard
    </h1>

    <p class="text-gray-500 mt-2">
        Pantau lokasi pelabuhan internasional berdasarkan negara yang dipilih.
    </p>

</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

    <!-- Sidebar -->

    <div class="lg:col-span-1">

        <div class="bg-white rounded-xl shadow border">

            <div class="p-5 border-b">

                <h2 class="font-bold text-lg">

                    🌍 Pilih Negara

                </h2>

            </div>

            <div class="p-5">

                <select
                    id="countrySelect"
                    class="w-full border rounded-lg p-3">

                    <option value="">
                        -- Pilih Negara --
                    </option>

                    @foreach($countries as $country)

                        <option
    value="{{ $country->name }}"
    data-name="{{ $country->name }}"
    data-lat="{{ $country->latitude }}"
    data-lng="{{ $country->longitude }}">

                            {{ $country->name }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        <div class="bg-white rounded-xl shadow border mt-5">

            <div class="p-5 border-b">

                <h2 class="font-bold">

                    Informasi Negara

                </h2>

            </div>

            <div class="p-5 space-y-3">

                <div>

                    <span class="text-gray-500">
                        Negara
                    </span>

                    <h3 id="countryName"
                        class="font-bold">

                        -

                    </h3>

                </div>

                <div>

                    <span class="text-gray-500">
                        Latitude
                    </span>

                    <h3 id="latitude"
                        class="font-bold">

                        -

                    </h3>

                </div>

                <div>

                    <span class="text-gray-500">
                        Longitude
                    </span>

                    <h3 id="longitude"
                        class="font-bold">

                        -

                    </h3>

                </div>

            </div>
<div>

    <span class="text-gray-500">
        Jumlah Pelabuhan
    </span>

    <h3 id="totalPorts"
        class="font-bold text-blue-700">

        -

    </h3>

</div>
        </div>
        </div>

    

    <!-- MAP -->

    <div class="lg:col-span-3">

        <div class="bg-white rounded-xl shadow border">

            <div class="p-5 border-b">

                <h2 class="font-bold text-lg">

                    🗺 Peta Lokasi Pelabuhan

                </h2>

            </div>

            <div id="map"
                 style="height:650px;"></div>

        </div>
<div class="bg-white rounded-xl shadow border mt-6">

    <div class="p-5 border-b">

        <h2 class="font-bold text-lg">
            📋 Daftar Pelabuhan
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full text-sm">

            <thead class="bg-gray-100">

                <tr>

                    <th class="px-4 py-3 text-left">No</th>

                    <th class="px-4 py-3 text-left">Nama Pelabuhan</th>

                    <th class="px-4 py-3 text-left">UNLOCODE</th>

                    <th class="px-4 py-3 text-left">Latitude</th>

                    <th class="px-4 py-3 text-left">Longitude</th>

                </tr>

            </thead>

            <tbody id="portsTable">

                <tr>

                    <td colspan="5"
                        class="text-center py-6 text-gray-500">

                        Pilih negara terlebih dahulu

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>
    </div>

</div>

@endsection
@push('scripts')

<script>

let map = L.map('map').setView([20,0],2);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{

    attribution:'© OpenStreetMap'

}).addTo(map);

let marker;
let portMarkers = [];

document.getElementById('countrySelect').addEventListener('change',function(){

    let option = this.options[this.selectedIndex];

    let lat = option.dataset.lat;

    let lng = option.dataset.lng;

let country = option.value;

    if(!lat || !lng) return;

    if(marker){
    map.removeLayer(marker);
}

portMarkers.forEach(function(m){
    map.removeLayer(m);
});

portMarkers = [];

    map.setView([lat,lng],6);

 fetch('/ports/data/' + country)
.then(response => response.json())
.then(data => {

    let ports = data.ports;

    document.getElementById('totalPorts').innerHTML = data.total;

    if(ports.length === 0){

        marker = L.marker([lat,lng]).addTo(map);

        marker.bindPopup("<b>"+country+"</b><br>Tidak ada data pelabuhan");

        return;

    }

let table = "";
let no = 1;
ports.forEach(function(port){

    if(port.latitude && port.longitude){

        let latitude = parseFloat(port.latitude);
        let longitude = parseFloat(port.longitude);

        let m = L.marker([latitude, longitude]).addTo(map);

        m.bindPopup(
            "<b>"+port.main_port_name+"</b><br>"
            +"UNLOCODE : "+(port.unlocode ?? "-")+"<br>"
            +"Country : "+country
        );

        portMarkers.push(m);
        table += `
<tr class="border-b hover:bg-gray-50">

    <td class="px-4 py-2">${no++}</td>

    <td class="px-4 py-2">

    <button
        class="text-blue-600 hover:underline font-semibold"
        onclick="zoomToPort(${latitude}, ${longitude}, '${port.main_port_name.replace(/'/g, "\\'")}')">

        ${port.main_port_name}

    </button>

</td>
    <td class="px-4 py-2">${port.unlocode ?? "-"}</td>

    <td class="px-4 py-2">${port.latitude}</td>

    <td class="px-4 py-2">${port.longitude}</td>

</tr>
`;

    }

});
document.getElementById('portsTable').innerHTML = table;
console.log("Jumlah marker :", portMarkers.length);
});
    document.getElementById('countryName').innerHTML = country;

    document.getElementById('latitude').innerHTML = lat;

    document.getElementById('longitude').innerHTML = lng;

});
function zoomToPort(lat, lng, name){

    map.setView([lat, lng], 11);

    L.popup()
        .setLatLng([lat, lng])
        .setContent("<b>" + name + "</b>")
        .openOn(map);

}

</script>

@endpush