<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Location;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with(['origin', 'destination'])
            ->orderBy('origin_id')
            ->orderBy('destination_id')
            ->paginate(15);
        
        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        $locations = Location::orderBy('nama')->get();
        return view('routes.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'jarak_km' => 'required|numeric|min:0',
            'waktu_tempuh_menit' => 'required|integer|min:0',
        ]);

        // Check if route already exists
        $exists = Route::where('origin_id', $validated['origin_id'])
            ->where('destination_id', $validated['destination_id'])
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Rute dari lokasi tersebut sudah ada.');
        }

        Route::create($validated);

        return redirect()->route('routes.index')
            ->with('success', 'Rute berhasil ditambahkan.');
    }

    public function edit(Route $route)
    {
        $locations = Location::orderBy('nama')->get();
        return view('routes.edit', compact('route', 'locations'));
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'jarak_km' => 'required|numeric|min:0',
            'waktu_tempuh_menit' => 'required|integer|min:0',
        ]);

        // Check if route already exists (excluding current)
        $exists = Route::where('origin_id', $validated['origin_id'])
            ->where('destination_id', $validated['destination_id'])
            ->where('id', '!=', $route->id)
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Rute dari lokasi tersebut sudah ada.');
        }

        $route->update($validated);

        return redirect()->route('routes.index')
            ->with('success', 'Rute berhasil diupdate.');
    }

    public function destroy(Route $route)
    {
        $route->delete();

        return redirect()->route('routes.index')
            ->with('success', 'Rute berhasil dihapus.');
    }
}
