@extends('layouts.app')

@section('content')

<!-- Single Country Analytics Header -->
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
            <span>📊</span> Analytics Dashboard
        </h1>
        <p class="text-sm text-slate-500 mt-1">Pemantauan indikator makroekonomi dan risiko supply chain per negara secara realtime.</p>
    </div>

    <div class="flex items-center bg-white border border-slate-200 rounded-lg p-1.5 shadow-sm">
        <label for="country-select" class="text-xs font-semibold text-slate-600 px-2 uppercase tracking-wider">Negara:</label>
        <select id="country-select" name="country" class="border-0 bg-slate-50 text-slate-800 text-sm font-semibold rounded-md py-1.5 px-3 focus:ring-2 focus:ring-slate-400 focus:outline-none">
            @foreach($countries as $c)
                @php $val = $c->iso_code ?? $c->code; @endphp
                <option value="{{ $val }}" {{ $country == $val || $country == $c->code || $country == $c->iso_code ? 'selected' : '' }}>
                    {{ $c->name }} ({{ $val }})
                </option>
            @endforeach
        </select>
        <span id="loading-spinner" class="hidden ml-2 text-slate-600 font-semibold animate-pulse text-xs flex items-center gap-1">
            <svg class="animate-spin h-4 w-4 text-slate-600 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memuat...
        </span>
    </div>
</div>

<!-- Single Country Stat Cards Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="stat-card bg-white rounded-lg border border-slate-200 p-4 shadow-sm transition-all duration-200">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">GDP (Nominal)</p>
        <h2 id="gdp-value" class="text-lg font-bold text-slate-900 mt-1">
            {{ number_format($gdpValue, 0, ',', '.') }}
        </h2>
    </div>

    <div class="stat-card bg-white rounded-lg border border-slate-200 p-4 shadow-sm transition-all duration-200">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Inflation Rate</p>
        <h2 id="inflation-value" class="text-lg font-bold text-slate-900 mt-1">
            {{ number_format($inflationValue, 2) }}%
        </h2>
    </div>

    <div class="stat-card bg-white rounded-lg border border-slate-200 p-4 shadow-sm transition-all duration-200">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Population</p>
        <h2 id="population-value" class="text-lg font-bold text-slate-900 mt-1">
            {{ number_format($populationValue, 0, ',', '.') }}
        </h2>
    </div>

    <div class="stat-card bg-white rounded-lg border border-slate-200 p-4 shadow-sm transition-all duration-200">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Export (% GDP)</p>
        <h2 id="export-value" class="text-lg font-bold text-slate-900 mt-1">
            {{ number_format($exportValue, 2) }}%
        </h2>
    </div>

    <div class="stat-card bg-white rounded-lg border border-slate-200 p-4 shadow-sm transition-all duration-200">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Import (% GDP)</p>
        <h2 id="import-value" class="text-lg font-bold text-slate-900 mt-1">
            {{ number_format($importValue, 2) }}%
        </h2>
    </div>
</div>

<!-- Single Country Risk Card -->
<div class="stat-card bg-white rounded-lg border border-slate-200 mt-4 p-5 shadow-sm transition-all duration-200">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Risk Assessment</h2>
            <div class="flex items-baseline gap-3 mt-1">
                <span id="risk-score-value" class="text-4xl font-extrabold text-slate-900">{{ $riskScore }}</span>
                <span class="text-xs text-slate-500 font-medium">/ 100 Risk Index</span>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1 text-right">Risk Level</p>
            <div id="risk-status-badge">
                @if($riskStatus == "LOW")
                    <span class="inline-flex items-center px-3 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold text-xs">
                        🟢 LOW RISK
                    </span>
                @elseif($riskStatus == "MEDIUM")
                    <span class="inline-flex items-center px-3 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-200 font-semibold text-xs">
                        🟡 MEDIUM RISK
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200 font-semibold text-xs">
                        🔴 HIGH RISK
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Section Divider -->
<hr class="my-10 border-slate-200">

<!-- ⚖️ Country Comparison Engine Section -->
<div class="mt-8 mb-12">
    <!-- Header Title -->
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
            <span class="p-1.5 bg-slate-100 rounded-md text-slate-700">⚖️</span>
            Country Comparison Engine
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Bandingkan 2 negara secara berdampingan dari seluruh 250 negara di dunia. Data statistik GDP, Inflasi, Populasi, Ekspor, Impor, Risiko, Cuaca, dan Mata Uang diperbarui secara realtime.
        </p>
    </div>

    <!-- Executive Country Selection Bar -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 mb-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <!-- Country A Selection -->
        <div class="flex items-center gap-3 flex-1 min-w-[260px]">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider w-20">Negara A:</span>
            <select id="c1-select" class="w-full border border-slate-300 rounded-md p-2 bg-slate-50 text-slate-900 font-semibold text-sm focus:bg-white focus:ring-2 focus:ring-slate-500 focus:outline-none">
                @foreach($countries as $c)
                    @php $val = $c->iso_code ?? $c->code; @endphp
                    <option value="{{ $val }}" {{ $c1Code == $val ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $val }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- VS Badge -->
        <div class="flex items-center justify-center">
            <span class="px-3 py-1 bg-slate-800 text-white font-bold text-xs rounded-md uppercase tracking-widest shadow-sm">
                VS
            </span>
        </div>

        <!-- Country B Selection -->
        <div class="flex items-center gap-3 flex-1 min-w-[260px]">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider w-20">Negara B:</span>
            <select id="c2-select" class="w-full border border-slate-300 rounded-md p-2 bg-slate-50 text-slate-900 font-semibold text-sm focus:bg-white focus:ring-2 focus:ring-slate-500 focus:outline-none">
                @foreach($countries as $c)
                    @php $val = $c->iso_code ?? $c->code; @endphp
                    <option value="{{ $val }}" {{ $c2Code == $val ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $val }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Spinner -->
        <div class="w-full lg:w-auto">
            <span id="compare-loading-spinner" class="hidden text-slate-700 font-semibold animate-pulse flex items-center gap-1.5 text-xs">
                <svg class="animate-spin h-4 w-4 text-slate-700 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memuat data perbandingan...
            </span>
        </div>
    </div>

    <!-- Clean Executive Comparison Table -->
    <div id="comparison-container" class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden transition-all duration-200">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider border-b border-slate-800">
                    <th class="py-3.5 px-5 font-bold w-1/3">Indikator Komparasi</th>
                    <th class="py-3.5 px-5 font-bold w-1/3 border-l border-slate-800">
                        <div class="flex items-center justify-between">
                            <span id="c1-name" class="text-sm font-extrabold text-white">{{ $comparison['c1']['name'] }}</span>
                            <span class="text-[10px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded uppercase font-semibold">Negara A</span>
                        </div>
                    </th>
                    <th class="py-3.5 px-5 font-bold w-1/3 border-l border-slate-800">
                        <div class="flex items-center justify-between">
                            <span id="c2-name" class="text-sm font-extrabold text-white">{{ $comparison['c2']['name'] }}</span>
                            <span class="text-[10px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded uppercase font-semibold">Negara B</span>
                        </div>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm font-medium text-slate-800">
                <!-- Capital & Region -->
                <tr class="bg-slate-50/50">
                    <td class="py-3 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ibu Kota & Region</td>
                    <td class="py-3 px-5 border-l border-slate-200 text-slate-700">
                        <span id="c1-capital">{{ $comparison['c1']['capital'] }}</span> (<span id="c1-region">{{ $comparison['c1']['region'] }}</span>)
                    </td>
                    <td class="py-3 px-5 border-l border-slate-200 text-slate-700">
                        <span id="c2-capital">{{ $comparison['c2']['capital'] }}</span> (<span id="c2-region">{{ $comparison['c2']['region'] }}</span>)
                    </td>
                </tr>

                <!-- GDP -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">GDP (Nominal USD)</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c1-gdp">{{ $comparison['c1']['gdpFormatted'] }}</span>
                            <span id="c1-gdp-badge" class="{{ $comparison['highlights']['gdpWinner'] === 'c1' ? '' : 'hidden' }} px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded">🏆 Higher</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c2-gdp">{{ $comparison['c2']['gdpFormatted'] }}</span>
                            <span id="c2-gdp-badge" class="{{ $comparison['highlights']['gdpWinner'] === 'c2' ? '' : 'hidden' }} px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded">🏆 Higher</span>
                        </div>
                    </td>
                </tr>

                <!-- Inflation -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Inflasi (%)</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c1-inflation">{{ $comparison['c1']['inflationFormatted'] }}</span>
                            <span id="c1-inflation-badge" class="{{ $comparison['highlights']['inflationWinner'] === 'c1' ? '' : 'hidden' }} px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded">✅ Lower</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c2-inflation">{{ $comparison['c2']['inflationFormatted'] }}</span>
                            <span id="c2-inflation-badge" class="{{ $comparison['highlights']['inflationWinner'] === 'c2' ? '' : 'hidden' }} px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded">✅ Lower</span>
                        </div>
                    </td>
                </tr>

                <!-- Population -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Populasi (Jiwa)</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c1-population">{{ $comparison['c1']['populationFormatted'] }}</span>
                            <span id="c1-pop-badge" class="{{ $comparison['highlights']['populationWinner'] === 'c1' ? '' : 'hidden' }} px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-300 text-[11px] font-bold rounded">Higher</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c2-population">{{ $comparison['c2']['populationFormatted'] }}</span>
                            <span id="c2-pop-badge" class="{{ $comparison['highlights']['populationWinner'] === 'c2' ? '' : 'hidden' }} px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-300 text-[11px] font-bold rounded">Higher</span>
                        </div>
                    </td>
                </tr>

                <!-- Export -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Ekspor (% GDP)</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c1-export">{{ $comparison['c1']['exportFormatted'] }}</span>
                            <span id="c1-export-badge" class="{{ $comparison['highlights']['exportWinner'] === 'c1' ? '' : 'hidden' }} px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded">Higher</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c2-export">{{ $comparison['c2']['exportFormatted'] }}</span>
                            <span id="c2-export-badge" class="{{ $comparison['highlights']['exportWinner'] === 'c2' ? '' : 'hidden' }} px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded">Higher</span>
                        </div>
                    </td>
                </tr>

                <!-- Import -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Impor (% GDP)</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <span id="c1-import">{{ $comparison['c1']['importFormatted'] }}</span>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <span id="c2-import">{{ $comparison['c2']['importFormatted'] }}</span>
                    </td>
                </tr>

                <!-- Risk Score & Level -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Risk Score & Assessment</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c1-risk-score">Score: {{ $comparison['c1']['riskScore'] }}</span>
                            <span id="c1-risk-badge" class="px-2.5 py-0.5 rounded text-xs font-bold {{ $comparison['c1']['riskStatus'] == 'LOW' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($comparison['c1']['riskStatus'] == 'MEDIUM' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                {{ $comparison['c1']['riskStatus'] }}
                            </span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-bold text-slate-900">
                        <div class="flex items-center justify-between">
                            <span id="c2-risk-score">Score: {{ $comparison['c2']['riskScore'] }}</span>
                            <span id="c2-risk-badge" class="px-2.5 py-0.5 rounded text-xs font-bold {{ $comparison['c2']['riskStatus'] == 'LOW' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($comparison['c2']['riskStatus'] == 'MEDIUM' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                {{ $comparison['c2']['riskStatus'] }}
                            </span>
                        </div>
                    </td>
                </tr>

                <!-- Weather -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Cuaca Terkini</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-medium text-slate-900">
                        <span id="c1-weather-cond">{{ $comparison['c1']['weatherCondition'] }}</span> (<span id="c1-weather-temp" class="font-bold text-slate-900">{{ $comparison['c1']['weatherTemp'] }}</span>)
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-medium text-slate-900">
                        <span id="c2-weather-cond">{{ $comparison['c2']['weatherCondition'] }}</span> (<span id="c2-weather-temp" class="font-bold text-slate-900">{{ $comparison['c2']['weatherTemp'] }}</span>)
                    </td>
                </tr>

                <!-- Currency -->
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-5 font-semibold text-slate-700">Mata Uang & Kurs USD</td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-medium text-slate-900">
                        <span id="c1-currency-code" class="font-bold">{{ $comparison['c1']['currencyCode'] }}</span> — <span id="c1-currency-usd" class="text-slate-600 text-xs">{{ $comparison['c1']['currencyFormatted'] }}</span>
                    </td>
                    <td class="py-3.5 px-5 border-l border-slate-200 font-medium text-slate-900">
                        <span id="c2-currency-code" class="font-bold">{{ $comparison['c2']['currencyCode'] }}</span> — <span id="c2-currency-usd" class="text-slate-600 text-xs">{{ $comparison['c2']['currencyFormatted'] }}</span>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Cross Currency Footer Strip -->
        <div id="cross-rate-banner" class="bg-slate-900 text-slate-200 py-3 px-5 text-center text-xs font-semibold border-t border-slate-800 flex items-center justify-center gap-2">
            <span class="text-slate-400">💱 Kurs Konversi Silang Mata Uang:</span>
            <span id="cross-rate-text" class="text-white font-extrabold text-sm">{{ $comparison['highlights']['crossRate'] ?? '-' }}</span>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Single Country Realtime Logic
    const countrySelect = document.getElementById('country-select');
    const loadingSpinner = document.getElementById('loading-spinner');
    const statCards = document.querySelectorAll('.stat-card');

    countrySelect.addEventListener('change', function () {
        const countryCode = this.value;
        if (!countryCode) return;

        loadingSpinner.classList.remove('hidden');
        statCards.forEach(card => card.classList.add('opacity-50'));

        fetch(`/analytics/data/${countryCode}`)
            .then(response => {
                if (!response.ok) throw new Error('Gagal mengambil data analytics');
                return response.json();
            })
            .then(data => {
                document.getElementById('gdp-value').textContent = data.gdpFormatted;
                document.getElementById('inflation-value').textContent = data.inflationFormatted;
                document.getElementById('population-value').textContent = data.populationFormatted;
                document.getElementById('export-value').textContent = data.exportFormatted;
                document.getElementById('import-value').textContent = data.importFormatted;
                document.getElementById('risk-score-value').textContent = data.riskScore;

                const badgeContainer = document.getElementById('risk-status-badge');
                if (data.riskStatus === 'LOW') {
                    badgeContainer.innerHTML = '<span class="inline-flex items-center px-3 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold text-xs">🟢 LOW RISK</span>';
                } else if (data.riskStatus === 'MEDIUM') {
                    badgeContainer.innerHTML = '<span class="inline-flex items-center px-3 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-200 font-semibold text-xs">🟡 MEDIUM RISK</span>';
                } else {
                    badgeContainer.innerHTML = '<span class="inline-flex items-center px-3 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200 font-semibold text-xs">🔴 HIGH RISK</span>';
                }

                const newUrl = `${window.location.pathname}?country=${countryCode}`;
                window.history.pushState({ path: newUrl }, '', newUrl);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memuat data negara.');
            })
            .finally(() => {
                loadingSpinner.classList.add('hidden');
                statCards.forEach(card => card.classList.remove('opacity-50'));
            });
    });

    // Country Comparison Engine Script
    const c1Select = document.getElementById('c1-select');
    const c2Select = document.getElementById('c2-select');
    const compareSpinner = document.getElementById('compare-loading-spinner');
    const compareContainer = document.getElementById('comparison-container');

    function updateComparison() {
        const c1 = c1Select.value;
        const c2 = c2Select.value;
        if (!c1 || !c2) return;

        if (compareSpinner) compareSpinner.classList.remove('hidden');
        if (compareContainer) compareContainer.classList.add('opacity-50');

        fetch(`/analytics/compare/${c1}/${c2}`)
            .then(res => {
                if (!res.ok) throw new Error('Gagal mengambil data perbandingan');
                return res.json();
            })
            .then(data => {
                const c1Data = data.c1;
                const c2Data = data.c2;
                const h = data.highlights;

                // Country 1 Header & Details Update
                document.getElementById('c1-name').textContent = c1Data.name;
                document.getElementById('c1-capital').textContent = c1Data.capital;
                document.getElementById('c1-region').textContent = c1Data.region;

                document.getElementById('c1-gdp').textContent = c1Data.gdpFormatted;
                document.getElementById('c1-inflation').textContent = c1Data.inflationFormatted;
                document.getElementById('c1-population').textContent = c1Data.populationFormatted;
                document.getElementById('c1-export').textContent = c1Data.exportFormatted;
                document.getElementById('c1-import').textContent = c1Data.importFormatted;
                document.getElementById('c1-risk-score').textContent = 'Score: ' + c1Data.riskScore;

                const c1RiskBadge = document.getElementById('c1-risk-badge');
                c1RiskBadge.textContent = c1Data.riskStatus;
                c1RiskBadge.className = `px-2.5 py-0.5 rounded text-xs font-bold ${c1Data.riskStatus === 'LOW' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : (c1Data.riskStatus === 'MEDIUM' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200')}`;

                document.getElementById('c1-weather-cond').textContent = c1Data.weatherCondition;
                document.getElementById('c1-weather-temp').textContent = c1Data.weatherTemp;
                document.getElementById('c1-currency-code').textContent = c1Data.currencyCode;
                document.getElementById('c1-currency-usd').textContent = c1Data.currencyFormatted;

                // Country 2 Header & Details Update
                document.getElementById('c2-name').textContent = c2Data.name;
                document.getElementById('c2-capital').textContent = c2Data.capital;
                document.getElementById('c2-region').textContent = c2Data.region;

                document.getElementById('c2-gdp').textContent = c2Data.gdpFormatted;
                document.getElementById('c2-inflation').textContent = c2Data.inflationFormatted;
                document.getElementById('c2-population').textContent = c2Data.populationFormatted;
                document.getElementById('c2-export').textContent = c2Data.exportFormatted;
                document.getElementById('c2-import').textContent = c2Data.importFormatted;
                document.getElementById('c2-risk-score').textContent = 'Score: ' + c2Data.riskScore;

                const c2RiskBadge = document.getElementById('c2-risk-badge');
                c2RiskBadge.textContent = c2Data.riskStatus;
                c2RiskBadge.className = `px-2.5 py-0.5 rounded text-xs font-bold ${c2Data.riskStatus === 'LOW' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : (c2Data.riskStatus === 'MEDIUM' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200')}`;

                document.getElementById('c2-weather-cond').textContent = c2Data.weatherCondition;
                document.getElementById('c2-weather-temp').textContent = c2Data.weatherTemp;
                document.getElementById('c2-currency-code').textContent = c2Data.currencyCode;
                document.getElementById('c2-currency-usd').textContent = c2Data.currencyFormatted;

                // Toggle Highlights Winner Badges
                document.getElementById('c1-gdp-badge').classList.toggle('hidden', h.gdpWinner !== 'c1');
                document.getElementById('c2-gdp-badge').classList.toggle('hidden', h.gdpWinner !== 'c2');

                document.getElementById('c1-inflation-badge').classList.toggle('hidden', h.inflationWinner !== 'c1');
                document.getElementById('c2-inflation-badge').classList.toggle('hidden', h.inflationWinner !== 'c2');

                document.getElementById('c1-pop-badge').classList.toggle('hidden', h.populationWinner !== 'c1');
                document.getElementById('c2-pop-badge').classList.toggle('hidden', h.populationWinner !== 'c2');

                document.getElementById('c1-export-badge').classList.toggle('hidden', h.exportWinner !== 'c1');
                document.getElementById('c2-export-badge').classList.toggle('hidden', h.exportWinner !== 'c2');

                document.getElementById('cross-rate-text').textContent = h.crossRate || '-';
            })
            .catch(err => console.error('Error fetching comparison:', err))
            .finally(() => {
                if (compareSpinner) compareSpinner.classList.add('hidden');
                if (compareContainer) compareContainer.classList.remove('opacity-50');
            });
    }

    c1Select.addEventListener('change', updateComparison);
    c2Select.addEventListener('change', updateComparison);
});
</script>

@endsection