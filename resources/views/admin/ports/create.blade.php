@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto py-8 px-4">

    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        ➕ Tambah Pelabuhan
    </h1>

    <p class="text-gray-500 mb-6">
        Tambahkan data pelabuhan baru.
    </p>

    <form action="{{ route('admin.ports.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow p-6">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block font-semibold mb-2">
                    World Port Index
                </label>

                <input type="text"
                       name="world_port_index"
                       value="{{ old('world_port_index') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Region
                </label>

                <input type="text"
                       name="region_name"
                       value="{{ old('region_name') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Nama Pelabuhan *
                </label>

                <input type="text"
                       name="main_port_name"
                       value="{{ old('main_port_name') }}"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Nama Alternatif
                </label>

                <input type="text"
                       name="alternate_port_name"
                       value="{{ old('alternate_port_name') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    UN/LOCODE
                </label>

                <input type="text"
                       name="unlocode"
                       value="{{ old('unlocode') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Country *
                </label>

                <input type="text"
                       name="country"
                       value="{{ old('country') }}"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Latitude
                </label>

                <input type="number"
                       step="any"
                       name="latitude"
                       value="{{ old('latitude') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Longitude
                </label>

                <input type="number"
                       step="any"
                       name="longitude"
                       value="{{ old('longitude') }}"
                       class="w-full border rounded-lg p-3">
            </div>

        </div>

        <div class="flex gap-3 mt-6">

            <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan
            </button>

            <a href="{{ route('admin.ports.index') }}"
               class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection