@extends('layouts.app')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-700">
        🌍 Countries
    </h1>

    <p class="text-gray-500 mt-2">
        Daftar negara yang digunakan dalam Global Supply Chain Risk Intelligence Platform.
    </p>

</div>

<div class="bg-white rounded-xl shadow border overflow-hidden">

    <div class="p-5 border-b">
        <h2 class="text-xl font-bold">
            Daftar Negara
        </h2>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>
                    <th class="px-5 py-3 text-left">No</th>
                    <th class="px-5 py-3 text-left">Negara</th>
                    <th class="px-5 py-3 text-left">Currency</th>
                    <th class="px-5 py-3 text-left">Region</th>
                </tr>

            </thead>

            <tbody>

                @forelse($countries as $index => $country)

                <tr class="border-t">

                    <td class="px-5 py-3">
                        {{ $index + 1 }}
                    </td>

                    <td class="px-5 py-3 font-semibold">
                        {{ $country->name }}
                    </td>

                    <td class="px-5 py-3">
                        {{ $country->currency ?? '-' }}
                    </td>

                    <td class="px-5 py-3">
                        {{ $country->region ?? '-' }}
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="4"
                        class="px-5 py-8 text-center text-gray-500">

                        Belum ada data negara.

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection