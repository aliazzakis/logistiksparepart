<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\Depot;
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
        $query = Delivery::with(['depot', 'driver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if (auth()->user()->isDriver()) {
            $query->where('driver_id', auth()->id());
        }

        $deliveries = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();
        return view('deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $customers = Customer::orderBy('nama')->get();
        $depots = Depot::orderBy('nama')->get();
        $drivers = User::where('role', 'driver')->orderBy('name')->get();
        $spareparts = Sparepart::where('stok', '>', 0)->orderBy('nama')->get();

        return view('deliveries.create', compact('customers', 'depots', 'drivers', 'spareparts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'depot_id' => 'required|exists:depots,id',
            'driver_id' => 'nullable|exists:users,id',
            'catatan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.customer_id' => 'required|exists:customers,id',
            'items.*.sparepart_id' => 'required|exists:spareparts,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        // Validasi stok untuk setiap sparepart
        $itemsBySparepart = collect($validated['items'])->groupBy('sparepart_id');
        $stockErrors = [];
        
        foreach ($itemsBySparepart as $sparepartId => $items) {
            $totalQty = $items->sum('qty');
            $sparepart = Sparepart::find($sparepartId);
            
            if (!$sparepart) {
                $stockErrors[] = "Sparepart dengan ID {$sparepartId} tidak ditemukan.";
                continue;
            }
            
            if ($sparepart->stok <= 0) {
                $stockErrors[] = "Stok {$sparepart->nama} sudah habis. Tidak dapat membuat pesanan.";
            } elseif ($totalQty > $sparepart->stok) {
                $stockErrors[] = "Stok {$sparepart->nama} tidak mencukupi. Diminta: {$totalQty}, Tersedia: {$sparepart->stok}.";
            }
        }
        
        if (!empty($stockErrors)) {
            return back()->withInput()->withErrors(['stock' => $stockErrors]);
        }

        // Get unique customers
        $customerIds = collect($validated['items'])->pluck('customer_id')->unique()->values()->toArray();

        // Calculate optimal route
        $routeResult = $this->dijkstraService->findOptimalRoute($validated['depot_id'], $customerIds, 'jarak');

        // Create delivery
        $delivery = Delivery::create([
            'kode' => Delivery::generateKode(),
            'tanggal' => $validated['tanggal'],
            'depot_id' => $validated['depot_id'],
            'driver_id' => $validated['driver_id'],
            'catatan' => $validated['catatan'],
            'status' => 'pending',
            'optimal_route' => $routeResult,
            'total_jarak' => $routeResult['total_distance'],
            'estimasi_waktu' => $routeResult['total_time'],
        ]);

        // Create items and update stock
        foreach ($validated['items'] as $item) {
            $sparepart = Sparepart::find($item['sparepart_id']);
            
            DeliveryItem::create([
                'delivery_id' => $delivery->id,
                'customer_id' => $item['customer_id'],
                'sparepart_id' => $item['sparepart_id'],
                'qty' => $item['qty'],
                'harga_satuan' => $sparepart->harga,
            ]);

            $sparepart->stok = max(0, $sparepart->stok - $item['qty']);
            $sparepart->save();
        }

        return redirect()->route('deliveries.show', $delivery)->with('success', 'Pengiriman berhasil dibuat!');
    }

    public function show(Delivery $delivery)
    {
        $delivery->load(['depot', 'driver', 'items.customer', 'items.sparepart']);
        $routeResult = $delivery->optimal_route;
        return view('deliveries.show', compact('delivery', 'routeResult'));
    }

    public function edit(Delivery $delivery)
    {
        if ($delivery->status !== 'pending') {
            return back()->with('error', 'Hanya pengiriman pending yang dapat diedit.');
        }

        $delivery->load('items');
        $depots = Depot::orderBy('nama')->get();
        $drivers = User::where('role', 'driver')->orderBy('name')->get();

        return view('deliveries.edit', compact('delivery', 'depots', 'drivers'));
    }

    public function update(Request $request, Delivery $delivery)
    {
        if ($delivery->status !== 'pending') {
            return back()->with('error', 'Hanya pengiriman pending yang dapat diedit.');
        }

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'driver_id' => 'nullable|exists:users,id',
            'catatan' => 'nullable|string',
        ]);

        $delivery->update($validated);
        return redirect()->route('deliveries.show', $delivery)->with('success', 'Pengiriman berhasil diupdate.');
    }

    public function destroy(Delivery $delivery)
    {
        if ($delivery->status !== 'pending') {
            return back()->with('error', 'Hanya pengiriman pending yang dapat dihapus.');
        }

        foreach ($delivery->items as $item) {
            $item->sparepart->stok += $item->qty;
            $item->sparepart->save();
        }

        $delivery->delete();
        return redirect()->route('deliveries.index')->with('success', 'Pengiriman berhasil dihapus.');
    }

    public function updateStatus(Request $request, Delivery $delivery)
    {
        $validated = $request->validate(['status' => 'required|in:pending,in_progress,delivered,cancelled']);

        if ($validated['status'] === 'cancelled' && $delivery->status !== 'cancelled') {
            foreach ($delivery->items as $item) {
                $item->sparepart->stok += $item->qty;
                $item->sparepart->save();
            }
        }

        $delivery->update(['status' => $validated['status']]);
        return back()->with('success', 'Status berhasil diupdate.');
    }

    public function calculateRoute(Request $request)
    {
        $validated = $request->validate([
            'depot_id' => 'required|exists:depots,id',
            'customer_ids' => 'required|array|min:1',
            'customer_ids.*' => 'exists:customers,id',
        ]);

        $result = $this->dijkstraService->findOptimalRoute($validated['depot_id'], $validated['customer_ids'], 'jarak');
        return response()->json($result);
    }

    // Print invoice for specific customer
    public function printInvoice(Delivery $delivery, Customer $customer)
    {
        $delivery->load(['depot', 'driver', 'items.sparepart']);
        $items = $delivery->items->where('customer_id', $customer->id);
        $total = $items->sum(fn($item) => $item->subtotal);

        return view('deliveries.invoice', compact('delivery', 'customer', 'items', 'total'));
    }
}
