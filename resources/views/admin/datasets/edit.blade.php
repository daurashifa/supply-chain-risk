@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        ✏️ Edit Dataset
    </h1>

    <p class="text-gray-500 mb-8">
        Perbarui informasi dataset.
    </p>

    <div class="bg-white rounded-xl shadow p-6">

        <form action="{{ route('admin.datasets.update', $dataset) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block font-semibold mb-2">Dataset Name</label>
                <input type="text" name="name" value="{{ old('name', $dataset->name) }}" class="w-full border rounded-lg p-3" required>
                @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block font-semibold mb-2">Data Type</label>
                <input type="text" name="data_type" value="{{ old('data_type', $dataset->data_type) }}" placeholder="Contoh: CSV, Excel, Economic Data" class="w-full border rounded-lg p-3">
                @error('data_type')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Description</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg p-3">{{ old('description', $dataset->description) }}</textarea>
                @error('description')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-between">
                <a href="{{ route('admin.datasets.index') }}" class="bg-gray-200 px-5 py-3 rounded-lg font-semibold">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">Update Dataset</button>
            </div>
        </form>

    </div>

</div>

@endsection
