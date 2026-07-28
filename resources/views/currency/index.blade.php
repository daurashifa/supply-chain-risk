@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Currency Impact Dashboard
</h1>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-600">
        <h3 class="text-gray-500 text-sm">Base Currency</h3>
        <p class="text-3xl font-bold text-blue-700 mt-2">
            {{ $currency['base_code'] }}
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-600">
        <h3 class="text-gray-500 text-sm">API Status</h3>
        <p class="text-2xl font-bold text-green-600 mt-2">
            🟢 Connected
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
        <h3 class="text-gray-500 text-sm">Currencies Loaded</h3>
        <p class="text-3xl font-bold text-yellow-600 mt-2">
            6
        </p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-600">
        <h3 class="text-gray-500 text-sm">Last Update</h3>
        <p class="text-lg font-semibold text-red-600 mt-2">
            {{ now()->format('d M Y H:i') }}
        </p>
    </div>

</div>
@if($currency)

<div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl shadow-lg p-6 text-white">

    <h2 class="text-2xl font-bold">
        Base Currency : {{ $currency['base_code'] }}
    </h2>

    <p class="mt-2 text-blue-100">
        Realtime Exchange Rate Monitoring
    </p>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">

@foreach(['IDR','EUR','GBP','JPY','CNY','AUD'] as $code)

<div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition p-6">

    <div class="flex justify-between">

        <h2 class="text-xl font-bold">
            {{ $code }}
        </h2>

        <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">
            LIVE
        </span>

    </div>

    <h1 class="text-3xl text-blue-700 font-bold mt-5">
        {{ number_format($currency['rates'][$code],2) }}
    </h1>

    <p class="text-gray-500 mt-2">
        Exchange Rate
    </p>

</div>

@endforeach

</div>

<div class="bg-white rounded-xl shadow-lg p-6 mt-8">

    <div class="flex justify-between">

        <h2 class="text-xl font-bold">
            Exchange Rate Overview
        </h2>

        <span class="text-gray-500">
            Last Update :
            {{ now()->format('d M Y H:i') }}
        </span>

    </div>

    <div id="chart" style="height:350px;"></div>

</div>
<div class="bg-white rounded-xl shadow-lg p-6 mt-8">

    <h2 class="text-2xl font-bold mb-6">
        Currency Converter
    </h2>

    <form action="{{ route('currency.convert') }}" method="POST">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="block mb-2 font-semibold">
                    Amount
                </label>

                <input
                    type="number"
                    name="amount"
                    value="1"
                    step="0.01"
                    class="w-full border rounded-lg p-3"
                    required>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    From
                </label>

                <select name="from" class="w-full border rounded-lg p-3">

                    <option>USD</option>
                    <option>EUR</option>
                    <option>GBP</option>
                    <option>IDR</option>
                    <option>JPY</option>
                    <option>CNY</option>
                    <option>AUD</option>

                </select>
            </div>

            <div>
                <label class="block mb-2 font-semibold">
                    To
                </label>

                <select name="to" class="w-full border rounded-lg p-3">

                    <option>IDR</option>
                    <option>USD</option>
                    <option>EUR</option>
                    <option>GBP</option>
                    <option>JPY</option>
                    <option>CNY</option>
                    <option>AUD</option>

                </select>
            </div>

            <div class="flex items-end">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg w-full">

                    Convert

                </button>

            </div>

        </div>

    </form>

    @if(session('result'))

    <div class="mt-6 bg-green-100 border border-green-300 rounded-lg p-5">

        <h3 class="font-bold text-green-700 mb-2">

            Conversion Result

        </h3>

        <p class="text-xl">

            {{ session('result.amount') }}

            {{ session('result.from') }}

            =

            <strong>

                {{ number_format(session('result.result'),2) }}

                {{ session('result.to') }}

            </strong>

        </p>

    </div>

    @endif

</div>
@else

<div class="bg-red-100 text-red-700 p-4 rounded">

    Gagal mengambil data kurs.

</div>

@endif

@endsection

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>

document.addEventListener("DOMContentLoaded", function(){

var options = {

    chart:{
        type:'bar',
        height:350
    },

    series:[{

        name:'Exchange Rate',

        data:[
            {{ $currency['rates']['IDR'] }},
            {{ $currency['rates']['EUR'] }},
            {{ $currency['rates']['GBP'] }},
            {{ $currency['rates']['JPY'] }},
            {{ $currency['rates']['CNY'] }},
            {{ $currency['rates']['AUD'] }}
        ]

    }],

    xaxis:{

        categories:[
            'IDR',
            'EUR',
            'GBP',
            'JPY',
            'CNY',
            'AUD'
        ]

    }

};

var chart = new ApexCharts(document.querySelector("#chart"), options);

chart.render();

});

</script>