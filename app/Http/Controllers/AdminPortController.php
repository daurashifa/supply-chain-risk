<?php

namespace App\Http\Controllers;

use App\Models\Port;
use Illuminate\Http\Request;

class AdminPortController extends Controller
{
    public function index()
    {
        $ports = Port::latest()->get();

        return view('admin.ports.index', compact('ports'));
    }

    public function create()
    {
        return view('admin.ports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'world_port_index' => 'nullable|string|max:255',
            'region_name' => 'nullable|string|max:255',
            'main_port_name' => 'required|string|max:255',
            'alternate_port_name' => 'nullable|string|max:255',
            'unlocode' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        Port::create([
            'world_port_index' => $request->world_port_index,
            'region_name' => $request->region_name,
            'main_port_name' => $request->main_port_name,
            'alternate_port_name' => $request->alternate_port_name,
            'unlocode' => $request->unlocode,
            'country' => $request->country,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()
            ->route('admin.ports.index')
            ->with('success', 'Pelabuhan berhasil ditambahkan.');
    }

    public function edit(Port $port)
    {
        return view('admin.ports.edit', compact('port'));
    }

    public function update(Request $request, Port $port)
    {
        $request->validate([
            'world_port_index' => 'nullable|string|max:255',
            'region_name' => 'nullable|string|max:255',
            'main_port_name' => 'required|string|max:255',
            'alternate_port_name' => 'nullable|string|max:255',
            'unlocode' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $port->update([
            'world_port_index' => $request->world_port_index,
            'region_name' => $request->region_name,
            'main_port_name' => $request->main_port_name,
            'alternate_port_name' => $request->alternate_port_name,
            'unlocode' => $request->unlocode,
            'country' => $request->country,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()
            ->route('admin.ports.index')
            ->with('success', 'Data pelabuhan berhasil diperbarui.');
    }

    public function destroy(Port $port)
    {
        $port->delete();

        return back()->with('success', 'Pelabuhan berhasil dihapus.');
    }
}