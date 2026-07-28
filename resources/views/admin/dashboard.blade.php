@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-10 px-6">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Dashboard Admin
        </h1>

        <p class="text-gray-500 mt-2">
            Selamat datang, {{ auth()->user()->name }}.
            Kelola data sistem Supply Chain Risk dari halaman ini.
        </p>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


        {{-- USER --}}
        <a href="{{ route('admin.users.index') }}"
           class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-3xl">
                    👥
                </div>

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Kelola User
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Kelola akun dan role pengguna.
                    </p>
                </div>

            </div>

            <div class="mt-5 text-blue-600 font-semibold">
                Kelola User →
            </div>

        </a>


        {{-- DATASET --}}
        <a href="{{ route('admin.datasets.index') }}"
           class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center text-3xl">
                    📊
                </div>

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Kelola Dataset
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Kelola dataset yang digunakan sistem.
                    </p>
                </div>

            </div>

            <div class="mt-5 text-green-600 font-semibold">
                Kelola Dataset →
            </div>

        </a>


        {{-- PELABUHAN --}}
        <a href="{{ route('admin.ports.index') }}"
           class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center text-3xl">
                    ⚓
                </div>

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Kelola Pelabuhan
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Kelola data pelabuhan dunia.
                    </p>
                </div>

            </div>

            <div class="mt-5 text-orange-600 font-semibold">
                Kelola Pelabuhan →
            </div>

        </a>


        {{-- ARTIKEL --}}
        <a href="{{ route('admin.articles.index') }}"
           class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center text-3xl">
                    📰
                </div>

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Artikel Analisis
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Kelola artikel analisis supply chain.
                    </p>
                </div>

            </div>

            <div class="mt-5 text-purple-600 font-semibold">
                Kelola Artikel →
            </div>

        </a>

    </div>

</div>

@endsection