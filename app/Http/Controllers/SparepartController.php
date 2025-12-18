<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        $query = Sparepart::with('supplier');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $spareparts = $query->orderBy('nama')->paginate(10)->withQueryString();
        $kategoris = Sparepart::distinct()->pluck('kategori')->filter();

        return view('spareparts.index', compact('spareparts', 'kategoris'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama')->get();
        return view('spareparts.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:spareparts,kode',
            'nama' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        Sparepart::create($validated);

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart berhasil ditambahkan.');
    }

    public function show(Sparepart $sparepart)
    {
        $sparepart->load('supplier');
        return view('spareparts.show', compact('sparepart'));
    }

    public function edit(Sparepart $sparepart)
    {
        $suppliers = Supplier::orderBy('nama')->get();
        return view('spareparts.edit', compact('sparepart', 'suppliers'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:50|unique:spareparts,kode,' . $sparepart->id,
            'nama' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        $sparepart->update($validated);

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart berhasil diupdate.');
    }

    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();

        return redirect()->route('spareparts.index')
            ->with('success', 'Sparepart berhasil dihapus.');
    }

    // Update stock
    public function updateStock(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'adjustment' => 'required|integer',
            'type' => 'required|in:add,subtract',
        ]);

        if ($validated['type'] === 'add') {
            $sparepart->stok += $validated['adjustment'];
        } else {
            $sparepart->stok = max(0, $sparepart->stok - $validated['adjustment']);
        }

        $sparepart->save();

        return back()->with('success', 'Stok berhasil diupdate.');
    }
}
