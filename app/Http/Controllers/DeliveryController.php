<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\Location;
use App\Models\Sparepart;
use App\Models\User;
use App\Services\DijkstraService;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    protected $dijkstraService;

    public function __construct(DijkstraService $dijkstraService)
    {
        $this->dijkstraService = $dijkstraService;
    }

    public function index(Request $request)
    {
        $query = Delivery::with(['origin', 'destination', 'driver']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter for driver - only show their deliveries
        if (auth()->user()->isDriver()) {
            $query->where('driver_id', auth()->id());
        }

        $deliveries = $query->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $locations = Location::orderBy('tipe')->orderBy('nama')->get();
        $depots = $locations->where('tipe', 'depot');
        $customers = $locations->where('tipe', 'customer');
        $drivers = User::where('role', 'driver')->orderBy('name')->get();
        $spareparts = Sparepart::where('stok', '>', 0)->orderBy('nama')->get();

        return view('deliveries.create', compact('depots', 'customers', 'drivers', 'spareparts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'driver_id' => 'nullable|exists:users,id',
            'catatan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.sparepart_id' => 'required|exists:spareparts,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        // Calculate shortest path using Dijkstra
        $routeResult = $this->dijkstraService->findShortestPath(
            $validated['origin_id'],
            $validated['destination_id'],
            'jarak'
        );

        // Create delivery
        $delivery = Delivery::create([
            'kode' => Delivery::generateKode(),
            'tanggal' => $validated['tanggal'],
            'origin_id' => $validated['origin_id'],
            'destination_id' => $validated['destination_id'],
            'driver_id' => $validated['driver_id'],
            'catatan' => $validated['catatan'],
            'status' => 'pending',
            'total_jarak' => $routeResult['total_distance'],
            'estimasi_waktu' => $routeResult['total_time'],
        ]);

        // Create delivery items and update stock
        foreach ($validated['items'] as $item) {
            DeliveryItem::create([
                'delivery_id' => $delivery->id,
                'sparepart_id' => $item['sparepart_id'],
                'qty' => $item['qty'],
            ]);

            // Reduce stock
            $sparepart = Sparepart::find($item['sparepart_id']);
            $sparepart->stok = max(0, $sparepart->stok - $item['qty']);
            $sparepart->save();
        }

        return redirect()->route('deliveries.show', $delivery)
            ->with('success', 'Pengiriman berhasil dibuat.');
    }

    public function show(Delivery $delivery)
    {
        $delivery->load(['origin', 'destination', 'driver', 'items.sparepart']);

        // Get route calculation
        $routeResult = $this->dijkstraService->findShortestPath(
            $delivery->origin_id,
            $delivery->destination_id,
            'jarak'
        );

        return view('deliveries.show', compact('delivery', 'routeResult'));
    }

    public function edit(Delivery $delivery)
    {
        if ($delivery->status !== 'pending') {
            return back()->with('error', 'Hanya pengiriman pending yang dapat diedit.');
        }

        $delivery->load('items');
        $locations = Location::orderBy('tipe')->orderBy('nama')->get();
        $depots = $locations->where('tipe', 'depot');
        $customers = $locations->where('tipe', 'customer');
        $drivers = User::where('role', 'driver')->orderBy('name')->get();
        $spareparts = Sparepart::orderBy('nama')->get();

        return view('deliveries.edit', compact('delivery', 'depots', 'customers', 'drivers', 'spareparts'));
    }

    public function update(Request $request, Delivery $delivery)
    {
        if ($delivery->status !== 'pending') {
            return back()->with('error', 'Hanya pengiriman pending yang dapat diedit.');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'driver_id' => 'nullable|exists:users,id',
            'catatan' => 'nullable|string',
        ]);

        // Recalculate route
        $routeResult = $this->dijkstraService->findShortestPath(
            $validated['origin_id'],
            $validated['destination_id'],
            'jarak'
        );

        $validated['total_jarak'] = $routeResult['total_distance'];
        $validated['estimasi_waktu'] = $routeResult['total_time'];

        $delivery->update($validated);

        return redirect()->route('deliveries.show', $delivery)
            ->with('success', 'Pengiriman berhasil diupdate.');
    }

    public function destroy(Delivery $delivery)
    {
        if ($delivery->status !== 'pending') {
            return back()->with('error', 'Hanya pengiriman pending yang dapat dihapus.');
        }

        // Restore stock
        foreach ($delivery->items as $item) {
            $sparepart = $item->sparepart;
            $sparepart->stok += $item->qty;
            $sparepart->save();
        }

        $delivery->delete();

        return redirect()->route('deliveries.index')
            ->with('success', 'Pengiriman berhasil dihapus.');
    }

    // Update delivery status
    public function updateStatus(Request $request, Delivery $delivery)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,delivered,cancelled',
        ]);

        // If cancelling, restore stock
        if ($validated['status'] === 'cancelled' && $delivery->status !== 'cancelled') {
            foreach ($delivery->items as $item) {
                $sparepart = $item->sparepart;
                $sparepart->stok += $item->qty;
                $sparepart->save();
            }
        }

        $delivery->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pengiriman berhasil diupdate.');
    }

    // Calculate route (AJAX)
    public function calculateRoute(Request $request)
    {
        $validated = $request->validate([
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id',
            'weight_type' => 'nullable|in:jarak,waktu',
        ]);

        $result = $this->dijkstraService->findShortestPath(
            $validated['origin_id'],
            $validated['destination_id'],
            $validated['weight_type'] ?? 'jarak'
        );

        return response()->json($result);
    }
}
