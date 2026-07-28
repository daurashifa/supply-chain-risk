@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-8 px-4">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                ⚓ Port Management
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola data pelabuhan yang digunakan dalam sistem.
            </p>
        </div>

        <a href="{{ route('admin.ports.create') }}"
           class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Tambah Pelabuhan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Port Name</th>
                    <th class="p-4 text-left">Country</th>
                    <th class="p-4 text-left">UN/LOCODE</th>
                    <th class="p-4 text-left">Region</th>
                    <th class="p-4 text-left">Latitude</th>
                    <th class="p-4 text-left">Longitude</th>
                    <th class="p-4 text-left">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($ports as $port)

                    <tr class="border-t">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $port->main_port_name }}
                        </td>

                        <td class="p-4">
                            {{ $port->country }}
                        </td>

                        <td class="p-4">
                            {{ $port->unlocode ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $port->region_name ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $port->latitude ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $port->longitude ?? '-' }}
                        </td>

                        <td class="p-4">

                            <div class="flex gap-2">

                                <a href="{{ route('admin.ports.edit', $port) }}"
                                   class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form action="{{ route('admin.ports.destroy', $port) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus data pelabuhan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-500">
                            Belum ada data pelabuhan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection