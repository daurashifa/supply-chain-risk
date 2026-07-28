@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto py-8 px-4">

    <h1 class="text-3xl font-bold text-gray-800">
        ➕ Tambah Artikel Analisis
    </h1>

    <p class="text-gray-500 mt-1 mb-6">
        Tambahkan artikel analisis baru.
    </p>

    <form action="{{ route('admin.articles.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow p-6">

        @csrf

        <div class="space-y-5">

            <div>
                <label class="block font-semibold mb-2">
                    Judul Artikel *
                </label>

                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Kategori
                </label>

                <input type="text"
                       name="category"
                       value="{{ old('category') }}"
                       placeholder="Contoh: Supply Chain Risk"
                       class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Ringkasan
                </label>

                <textarea name="summary"
                          rows="3"
                          class="w-full border rounded-lg p-3">{{ old('summary') }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Isi Artikel *
                </label>

                <textarea name="content"
                          rows="10"
                          required
                          class="w-full border rounded-lg p-3">{{ old('content') }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-2">
                    Author
                </label>

                <input type="text"
                       name="author"
                       value="{{ old('author') }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="flex items-center gap-2">

                <input type="checkbox"
                       name="is_published"
                       value="1"
                       checked
                       class="w-4 h-4">

                <label>
                    Publish artikel
                </label>

            </div>

        </div>

        <div class="flex gap-3 mt-6">

            <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg">
                Simpan Artikel
            </button>

            <a href="{{ route('admin.articles.index') }}"
               class="px-5 py-2 bg-gray-500 text-white rounded-lg">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection