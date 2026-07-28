@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl font-bold text-blue-700 mb-2">
        <i class="fas fa-star text-yellow-400"></i> Favorite Monitoring
    </h1>
    <p class="text-gray-500">
        Live macroeconomic and risk monitoring for your selected priority countries.
    </p>
</div>

@if(count($favorites) === 0)
    <div class="bg-white rounded-xl shadow p-10 text-center border-2 border-dashed border-gray-300">
        <i class="fas fa-star text-5xl text-gray-300 mb-4"></i>
        <h2 class="text-xl font-semibold text-gray-600">No Favorites Yet</h2>
        <p class="text-gray-500 mt-2">Go to the Dashboard, select a country, and click "Add to Favorite" to monitor it here.</p>
        <a href="{{ route('dashboard') }}" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
            Go to Dashboard
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="favorites-grid">
        @foreach($favorites as $fav)
            @php $code = $fav->country->iso_code ?? $fav->country->id; @endphp
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden relative favorite-card" data-code="{{ $code }}">
                
                <!-- Card Header -->
                <div class="p-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                    <div class="flex items-center gap-3">
                        <img src="{{ $fav->country->flag_url ?? 'https://flagcdn.com/w40/un.png' }}" alt="{{ $fav->country->name }}" class="w-8 h-6 rounded shadow-sm object-cover">
                        <h2 class="text-lg font-bold text-slate-800">{{ $fav->country->name }}</h2>
                    </div>
                    <button class="remove-fav-btn text-rose-500 hover:text-rose-700 transition" data-id="{{ $fav->country->id }}" title="Remove from Favorites">
                        <i class="fas fa-times-circle text-xl"></i>
                    </button>
                </div>

                <!-- Skeleton Loader -->
                <div class="p-5 loading-skeleton">
                    <div class="animate-pulse flex flex-col gap-4">
                        <div class="h-4 bg-slate-200 rounded w-3/4"></div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="h-16 bg-slate-200 rounded"></div>
                            <div class="h-16 bg-slate-200 rounded"></div>
                            <div class="h-16 bg-slate-200 rounded"></div>
                            <div class="h-16 bg-slate-200 rounded"></div>
                        </div>
                    </div>
                </div>

                <!-- Loaded Data Container -->
                <div class="p-5 loaded-data hidden">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <!-- GDP -->
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="text-slate-500 font-semibold block text-xs uppercase mb-1">GDP (USD)</span>
                            <span class="font-bold text-slate-800 gdp-val text-base"></span>
                        </div>
                        <!-- Inflation -->
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="text-slate-500 font-semibold block text-xs uppercase mb-1">Inflation</span>
                            <span class="font-bold text-rose-600 inflation-val text-base"></span>
                        </div>
                        <!-- Currency -->
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="text-slate-500 font-semibold block text-xs uppercase mb-1">Exchange Rate</span>
                            <span class="font-bold text-emerald-600 currency-val text-base"></span>
                        </div>
                        <!-- Risk Score -->
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                            <span class="text-slate-500 font-semibold block text-xs uppercase mb-1">Risk Score</span>
                            <span class="font-bold risk-val text-base inline-flex items-center gap-1"></span>
                        </div>
                    </div>

                    <!-- Weather Banner -->
                    <div class="mt-4 bg-blue-50 border border-blue-100 rounded-lg p-3 flex items-center justify-between">
                        <span class="text-blue-800 font-semibold text-sm">🌦 Current Weather</span>
                        <span class="font-bold text-blue-900 text-sm weather-val"></span>
                    </div>
                </div>

            </div>
        @endforeach
    </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    const cards = document.querySelectorAll('.favorite-card');

    cards.forEach(card => {
        const code = card.getAttribute('data-code');
        
        // Fetch async data for each favorite country
        fetch(`/analytics/data/${code}`)
            .then(res => res.json())
            .then(data => {
                // Populate data
                card.querySelector('.gdp-val').textContent = data.gdpFormatted || '-';
                card.querySelector('.inflation-val').textContent = data.inflationFormatted || '-';
                card.querySelector('.currency-val').textContent = data.currencyFormatted || '-';
                
                // Risk Badge logic
                const riskContainer = card.querySelector('.risk-val');
                if (data.riskStatus === 'LOW') {
                    riskContainer.innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-500"></span> ${data.riskScore} (Low)`;
                    riskContainer.className = 'font-bold text-emerald-700 risk-val text-base flex items-center gap-1.5';
                } else if (data.riskStatus === 'MEDIUM') {
                    riskContainer.innerHTML = `<span class="w-2 h-2 rounded-full bg-amber-500"></span> ${data.riskScore} (Med)`;
                    riskContainer.className = 'font-bold text-amber-700 risk-val text-base flex items-center gap-1.5';
                } else {
                    riskContainer.innerHTML = `<span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span> ${data.riskScore} (High)`;
                    riskContainer.className = 'font-bold text-rose-700 risk-val text-base flex items-center gap-1.5';
                }

                card.querySelector('.weather-val').textContent = `${data.weatherCondition} ${data.weatherTemp !== 'N/A' ? '(' + data.weatherTemp + ')' : ''}`;

                // Swap visibility
                card.querySelector('.loading-skeleton').classList.add('hidden');
                card.querySelector('.loaded-data').classList.remove('hidden');
            })
            .catch(err => {
                console.error("Error loading favorite data for " + code, err);
                card.querySelector('.loading-skeleton').innerHTML = `<p class="text-sm text-rose-500 py-4"><i class="fas fa-exclamation-triangle"></i> Failed to load data.</p>`;
            });
    });

    // Remove Favorite Logic
    document.querySelectorAll('.remove-fav-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const countryId = this.getAttribute('data-id');
            const card = this.closest('.favorite-card');
            
            if (confirm('Remove this country from favorites?')) {
                fetch('{{ route('favorites.toggle') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ country_id: countryId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'removed') {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        card.style.transition = 'all 0.3s ease';
                        setTimeout(() => {
                            card.remove();
                            // If no cards left, reload page to show empty state
                            if (document.querySelectorAll('.favorite-card').length === 0) {
                                window.location.reload();
                            }
                        }, 300);
                    }
                })
                .catch(err => alert("Error removing favorite."));
            }
        });
    });
});
</script>
@endpush
@endsection