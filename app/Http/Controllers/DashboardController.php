<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Delivery;
use App\Models\Sparepart;
use App\Models\Location;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'total_spareparts' => Sparepart::count(),
            'total_stok' => Sparepart::sum('stok'),
            'total_deliveries' => Delivery::count(),
            'pending_deliveries' => Delivery::where('status', 'pending')->count(),
            'in_progress_deliveries' => Delivery::where('status', 'in_progress')->count(),
            'completed_deliveries' => Delivery::where('status', 'delivered')->count(),
            'total_locations' => Location::count(),
        ];

        // Recent deliveries
        $recentDeliveries = Delivery::with(['origin', 'destination', 'driver'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Low stock spareparts
        $lowStockItems = Sparepart::where('stok', '<', 20)
            ->orderBy('stok', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'stats', 'recentDeliveries', 'lowStockItems'));
    }
}
