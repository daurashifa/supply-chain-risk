<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use Illuminate\Http\Request;

class AdminDatasetController extends Controller
{
    public function index()
    {
        $datasets = Dataset::latest()->get();

        return view('admin.datasets.index', compact('datasets'));
    }

    public function create()
    {
        return view('admin.datasets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'data_type' => 'nullable|string|max:255',
        ]);

        Dataset::create([
            'name' => $request->name,
            'description' => $request->description,
            'data_type' => $request->data_type,
        ]);

        return redirect()
            ->route('admin.datasets.index')
            ->with('success', 'Dataset berhasil ditambahkan.');
    }

    public function edit(Dataset $dataset)
    {
        return view('admin.datasets.edit', compact('dataset'));
    }

    public function update(Request $request, Dataset $dataset)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'data_type' => 'nullable|string|max:255',
        ]);

        $dataset->update([
            'name' => $request->name,
            'description' => $request->description,
            'data_type' => $request->data_type,
        ]);

        return redirect()
            ->route('admin.datasets.index')
            ->with('success', 'Dataset berhasil diperbarui.');
    }

    public function destroy(Dataset $dataset)
    {
        $dataset->delete();

        return back()->with('success', 'Dataset berhasil dihapus.');
    }
}