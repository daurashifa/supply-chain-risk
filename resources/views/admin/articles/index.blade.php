@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto py-8 px-4">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                📰 Artikel Analisis
            </h1>
            <p class="text-gray-500 mt-1">
                Kelola artikel analisis supply chain dan risiko global.
            </p>
        </div>

        <a href="{{ route('admin.articles.create') }}"
           class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Tambah Artikel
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
                    <th class="p-4 text-left">Judul</th>
                    <th class="p-4 text-left">Kategori</th>
                    <th class="p-4 text-left">Author</th>
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($articles as $article)

                    <tr class="border-t">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $article->title }}
                        </td>

                        <td class="p-4">
                            {{ $article->category ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $article->author ?? '-' }}
                        </td>

                        <td class="p-4">

                            @if($article->is_published)
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                    Published
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs">
                                    Draft
                                </span>
                            @endif

                        </td>

                        <td class="p-4">

                            <div class="flex gap-2">

                                <a href="{{ route('admin.articles.edit', $article) }}"
                                   class="px-3 py-1 bg-yellow-500 text-white rounded">
                                    Edit
                                </a>

                                <form action="{{ route('admin.articles.destroy', $article) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus artikel ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="p-8 text-center text-gray-500">
                            Belum ada artikel analisis.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection