<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Sparepart;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Driver gets special dashboard
        if ($user->isDriver()) {
            return $this->driverDashboard($user);
        }
        
        // Admin/Staff dashboard
        $stats = [
            'total_spareparts' => Sparepart::count(),
            'total_stok' => Sparepart::sum('stok'),
            'total_deliveries' => Delivery::count(),
            'pending_deliveries' => Delivery::where('status', 'pending')->count(),
            'in_progress_deliveries' => Delivery::where('status', 'in_progress')->count(),
            'completed_deliveries' => Delivery::where('status', 'delivered')->count(),
            'total_customers' => Customer::count(),
        ];

        $recentDeliveries = Delivery::with(['depot', 'driver'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $lowStockItems = Sparepart::where('stok', '<', 20)
            ->orderBy('stok', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'stats', 'recentDeliveries', 'lowStockItems'));
    }

    private function driverDashboard($user)
    {
        // Active jobs (pending + in_progress)
        $activeJobs = Delivery::with(['depot', 'items.customer', 'items.sparepart'])
            ->where('driver_id', $user->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('tanggal', 'asc')
            ->get();

        // Completed jobs (delivered)
        $completedJobs = Delivery::with(['depot', 'items.customer'])
            ->where('driver_id', $user->id)
            ->where('status', 'delivered')
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        // Stats
        $stats = [
            'total_completed' => Delivery::where('driver_id', $user->id)->where('status', 'delivered')->count(),
            'total_distance' => Delivery::where('driver_id', $user->id)->where('status', 'delivered')->sum('total_jarak'),
            'active_count' => $activeJobs->count(),
            'this_month' => Delivery::where('driver_id', $user->id)
                ->where('status', 'delivered')
                ->whereMonth('updated_at', now()->month)
                ->count(),
        ];

        return view('dashboard.driver', compact('user', 'activeJobs', 'completedJobs', 'stats'));
    }
}
