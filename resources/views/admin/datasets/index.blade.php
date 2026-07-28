@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-8 px-4">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                📂 Dataset Management
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola dataset yang digunakan dalam sistem supply chain risk.
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                ← Admin Dashboard
            </a>

            <a href="{{ route('admin.datasets.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                + Tambah Dataset
            </a>

        </div>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>

    @endif


    {{-- DATASET TABLE --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">
                Daftar Dataset
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Total dataset: {{ $datasets->count() }}
            </p>
        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="p-4 text-left">
                            No
                        </th>

                        <th class="p-4 text-left">
                            Nama Dataset
                        </th>

                        <th class="p-4 text-left">
                            Tipe Data
                        </th>

                        <th class="p-4 text-left">
                            Deskripsi
                        </th>

                        <th class="p-4 text-left">
                            File
                        </th>

                        <th class="p-4 text-left">
                            Tanggal
                        </th>

                        <th class="p-4 text-left">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($datasets as $dataset)

                        <tr class="border-t hover:bg-gray-50">

                            <td class="p-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="p-4 font-semibold text-gray-800">
                                {{ $dataset->name }}
                            </td>

                            <td class="p-4">

                                @if($dataset->data_type)

                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">
                                        {{ $dataset->data_type }}
                                    </span>

                                @else

                                    <span class="text-gray-400">
                                        -
                                    </span>

                                @endif

                            </td>

                            <td class="p-4 text-gray-600 max-w-xs">
                                {{ $dataset->description ?? '-' }}
                            </td>

                            <td class="p-4">

                                @if($dataset->file_path)

                                    <span class="text-green-600">
                                        ✓ Tersedia
                                    </span>

                                @else

                                    <span class="text-gray-400">
                                        Tidak ada
                                    </span>

                                @endif

                            </td>

                            <td class="p-4 text-gray-500">
                                {{ $dataset->created_at->format('d/m/Y') }}
                            </td>

                            <td class="p-4">

                                <form action="{{ route('admin.datasets.destroy', $dataset) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus dataset ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="p-10 text-center text-gray-500">

                                <div class="text-4xl mb-3">
                                    📂
                                </div>

                                <p class="font-semibold">
                                    Belum ada dataset.
                                </p>

                                <p class="text-sm mt-1">
                                    Klik tombol "Tambah Dataset" untuk menambahkan dataset.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection