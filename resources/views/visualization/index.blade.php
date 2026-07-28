@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
            <i class="fas fa-chart-pie text-blue-600"></i> Data Visualization
        </h1>
        <p class="text-sm text-slate-500 mt-2">Real-time monitoring of macroeconomic indicators and supply chain risk trends.</p>
    </div>

    <div class="flex items-center bg-white border border-slate-200 rounded-lg p-1.5 shadow-sm">
        <label for="country-select" class="text-xs font-semibold text-slate-600 px-2 uppercase tracking-wider">Country:</label>
        <select id="country-select" class="border-0 bg-slate-50 text-slate-800 text-sm font-bold rounded-md py-2 px-4 focus:ring-2 focus:ring-blue-500 focus:outline-none cursor-pointer">
            @foreach($countries as $c)
                @php $val = $c->iso_code ?? $c->code; @endphp
                <option value="{{ $val }}" {{ $country == $val ? 'selected' : '' }}>
                    {{ $c->name }} ({{ $val }})
                </option>
            @endforeach
        </select>
        <span id="loading-spinner" class="hidden ml-3 text-blue-600 font-semibold animate-pulse text-xs flex items-center gap-2">
            <i class="fas fa-circle-notch fa-spin"></i> Loading Data...
        </span>
    </div>
</div>

<!-- Main Visualization Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
    
    <!-- GDP Trend Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
        <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-chart-area text-emerald-500"></i> GDP Trend (Historical)
            </h2>
            <span class="text-xs font-semibold bg-emerald-100 text-emerald-700 px-2 py-1 rounded">World Bank</span>
        </div>
        <div class="p-4" style="min-height: 320px;">
            <div id="chart-gdp"></div>
        </div>
    </div>

    <!-- Inflation Trend Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
        <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-chart-bar text-rose-500"></i> Inflation Trend (Historical)
            </h2>
            <span class="text-xs font-semibold bg-rose-100 text-rose-700 px-2 py-1 rounded">World Bank</span>
        </div>
        <div class="p-4" style="min-height: 320px;">
            <div id="chart-inflation"></div>
        </div>
    </div>

    <!-- Currency Live Trend Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
        <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-money-bill-wave text-blue-500 animate-pulse"></i> Currency Exchange (Live)
            </h2>
            <span class="text-xs font-semibold bg-blue-100 text-blue-700 px-2 py-1 rounded flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span> Real-time
            </span>
        </div>
        <div class="p-4" style="min-height: 320px;">
            <div id="chart-currency"></div>
        </div>
    </div>

    <!-- Risk Score Live Trend Chart -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative">
        <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-amber-500"></i> Risk Assessment Trend (Live)
            </h2>
            <span class="text-xs font-semibold bg-amber-100 text-amber-700 px-2 py-1 rounded flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-amber-600 animate-ping"></span> Real-time
            </span>
        </div>
        <div class="p-4" style="min-height: 320px;">
            <div id="chart-risk"></div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const countrySelect = document.getElementById('country-select');
    const loadingSpinner = document.getElementById('loading-spinner');
    
    // ApexCharts Instances
    let chartGdp, chartInflation, chartCurrency, chartRisk;
    
    // Intervals for Live Data Simulation
    let currencyInterval, riskInterval;
    let currentCurrencyRate = 0;
    let baseRisk = 0;
    
    // Currency Live Data Array
    let currencyData = [];
    let riskData = [];

    // Initialize Charts with empty/dummy configuration
    const initCharts = () => {
        // GDP Chart (Area)
        const gdpOptions = {
            series: [{ name: 'GDP (USD)', data: [] }],
            chart: { type: 'area', height: 300, toolbar: { show: false }, zoom: { enabled: false } },
            colors: ['#10b981'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1, stops: [0, 90, 100] } },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            xaxis: { categories: [], tooltip: { enabled: false } },
            yaxis: { labels: { formatter: (val) => { return (val / 1000000000).toFixed(1) + ' B' } } },
            theme: { mode: 'light' }
        };
        chartGdp = new ApexCharts(document.querySelector("#chart-gdp"), gdpOptions);
        chartGdp.render();

        // Inflation Chart (Bar)
        const inflationOptions = {
            series: [{ name: 'Inflation (%)', data: [] }],
            chart: { type: 'bar', height: 300, toolbar: { show: false } },
            colors: ['#f43f5e'],
            plotOptions: { bar: { borderRadius: 4, dataLabels: { position: 'top' } } },
            dataLabels: {
                enabled: true,
                formatter: function (val) { return val + "%"; },
                offsetY: -20,
                style: { fontSize: '10px', colors: ["#304758"] }
            },
            xaxis: { categories: [] },
            yaxis: { title: { text: "Percent (%)" } }
        };
        chartInflation = new ApexCharts(document.querySelector("#chart-inflation"), inflationOptions);
        chartInflation.render();

        // Currency Chart (Live Line)
        const currencyOptions = {
            series: [{ name: 'Exchange Rate', data: [] }],
            chart: { 
                type: 'line', 
                height: 300, 
                animations: { enabled: true, easing: 'linear', dynamicAnimation: { speed: 1000 } }, 
                toolbar: { show: false }, 
                zoom: { enabled: false } 
            },
            colors: ['#3b82f6'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 0 },
            xaxis: { type: 'datetime', range: 20000 },
            yaxis: { max: 100, min: 0, labels: { formatter: (val) => val.toFixed(2) } },
            legend: { show: false }
        };
        chartCurrency = new ApexCharts(document.querySelector("#chart-currency"), currencyOptions);
        chartCurrency.render();

        // Risk Chart (Live Radial/Line)
        const riskOptions = {
            series: [{ name: 'Risk Score', data: [] }],
            chart: { 
                type: 'area', 
                height: 300, 
                animations: { enabled: true, easing: 'linear', dynamicAnimation: { speed: 2000 } }, 
                toolbar: { show: false }, 
                zoom: { enabled: false } 
            },
            colors: ['#f59e0b'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.5, opacityTo: 0.1, stops: [0, 90, 100] } },
            dataLabels: { enabled: false },
            stroke: { curve: 'straight', width: 2 },
            markers: { size: 0 },
            xaxis: { type: 'datetime', range: 40000 },
            yaxis: { max: 100, min: 0 },
            legend: { show: false }
        };
        chartRisk = new ApexCharts(document.querySelector("#chart-risk"), riskOptions);
        chartRisk.render();
    };

    const fetchTrendData = (countryCode) => {
        loadingSpinner.classList.remove('hidden');
        
        // Clear Live Intervals during fetch
        clearInterval(currencyInterval);
        clearInterval(riskInterval);

        fetch(`/visualization/data/${countryCode}`)
            .then(res => res.json())
            .then(data => {
                // Update GDP Historical Chart
                const gdpYears = data.gdp.map(i => i.year);
                const gdpVals = data.gdp.map(i => i.value);
                chartGdp.updateSeries([{ data: gdpVals }]);
                chartGdp.updateOptions({ xaxis: { categories: gdpYears } });

                // Update Inflation Historical Chart
                const infYears = data.inflation.map(i => i.year);
                const infVals = data.inflation.map(i => i.value);
                chartInflation.updateSeries([{ data: infVals }]);
                chartInflation.updateOptions({ xaxis: { categories: infYears } });

                // Start Live Currency Simulation based on fetched rate
                currentCurrencyRate = data.currency.rate;
                currencyData = [];
                let now = new Date().getTime();
                
                // Pre-fill slightly
                for(let i = 0; i < 20; i++) {
                    currencyData.push([now - (20-i)*1000, currentCurrencyRate]);
                }
                
                chartCurrency.updateOptions({
                    yaxis: {
                        min: currentCurrencyRate * 0.99,
                        max: currentCurrencyRate * 1.01
                    }
                });
                
                // Live updater for currency
                currencyInterval = setInterval(() => {
                    const time = new Date().getTime();
                    // Add small realistic market jitter (± 0.05%)
                    const jitter = currentCurrencyRate * (Math.random() * 0.001 - 0.0005);
                    let newRate = currencyData[currencyData.length - 1][1] + jitter;
                    
                    currencyData.push([time, newRate]);
                    if (currencyData.length > 30) currencyData.shift();
                    
                    chartCurrency.updateSeries([{ name: data.currency.code + ' Rate', data: currencyData }]);
                }, 1000);

                // Start Live Risk Simulation
                baseRisk = data.baseRiskScore;
                riskData = [];
                now = new Date().getTime();
                for(let i = 0; i < 20; i++) {
                    riskData.push([now - (20-i)*2000, baseRisk]);
                }
                
                riskInterval = setInterval(() => {
                    const time = new Date().getTime();
                    // Risk jitter (± 2 points)
                    let jitter = Math.floor(Math.random() * 5) - 2;
                    let currentRisk = baseRisk + jitter;
                    if(currentRisk > 100) currentRisk = 100;
                    if(currentRisk < 0) currentRisk = 0;
                    
                    riskData.push([time, currentRisk]);
                    if (riskData.length > 30) riskData.shift();
                    
                    chartRisk.updateSeries([{ name: 'Risk Score', data: riskData }]);
                }, 2000);

                // Update URL quietly
                const newUrl = `${window.location.pathname}?country=${countryCode}`;
                window.history.pushState({ path: newUrl }, '', newUrl);
            })
            .catch(err => {
                console.error("Error fetching data:", err);
            })
            .finally(() => {
                loadingSpinner.classList.add('hidden');
            });
    };

    initCharts();
    fetchTrendData(countrySelect.value);

    countrySelect.addEventListener('change', function () {
        fetchTrendData(this.value);
    });
});
</script>
@endpush
@endsection
