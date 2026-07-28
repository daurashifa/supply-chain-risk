<div class="w-64 bg-blue-900 text-white min-h-screen">

    <div class="text-center py-6 border-b border-blue-700">

        <h2 class="text-xl font-bold">
            Supply Chain
        </h2>

        <p class="text-sm text-blue-200">
            Risk Intelligence
        </p>

    </div>

    <nav class="mt-6">

    <a href="{{ route('dashboard') }}" class="block px-6 py-3 hover:bg-blue-700">
        <i class="fas fa-house mr-2"></i> Dashboard
    </a>

    <a href="/countries" class="block px-6 py-3 hover:bg-blue-700">
        <i class="fas fa-globe mr-2"></i> Countries
    </a>

    <a href="{{ route('weather') }}" class="block px-6 py-3 hover:bg-blue-700">
    <i class="fas fa-cloud-sun mr-2"></i> Weather
</a>
    <a href="{{ route('currency') }}" class="block px-6 py-3 hover:bg-blue-700">
        <i class="fas fa-dollar-sign mr-2"></i> Currency
    </a>

    <a href="{{ route('news') }}" class="block px-6 py-3 hover:bg-blue-700">
        <i class="fas fa-newspaper mr-2"></i> News
    </a>

<a href="{{ route('ports') }}" class="block px-6 py-3 hover:bg-blue-700">
    <i class="fas fa-anchor mr-2"></i> Port Dashboard
</a>

<a href="{{ route('favorites') }}" class="block px-6 py-3 hover:bg-blue-700">
    <i class="fas fa-star mr-2"></i> Favorite Monitoring
</a>
    <a href="{{ route('analytics') }}" class="block px-6 py-3 hover:bg-blue-700">
        <i class="fas fa-chart-line mr-2"></i> Analytics
    </a>

    <a href="{{ route('visualization') }}" class="block px-6 py-3 hover:bg-blue-700">
        <i class="fas fa-chart-pie mr-2"></i> Data Visualization
    </a>

</nav>

</div>