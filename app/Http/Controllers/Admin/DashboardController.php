<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ride;
use App\Models\DriverProfile;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalUsers = User::count();
        $totalClients = User::where('role', 'client')->count();
        $totalDrivers = User::where('role', 'driver')->count();
        $activeDrivers = DriverProfile::where('is_online', true)->where('status', 'approved')->count();
        $pendingDrivers = DriverProfile::where('status', 'pending')->count();
        
        $totalRides = Ride::count();
        $completedRides = Ride::where('status', 'completed')->count();
        $activeRides = Ride::whereIn('status', ['accepted', 'started'])->count();
        $cancelledRides = Ride::where('status', 'cancelled')->count();
        
        $totalRevenue = Ride::where('status', 'completed')->sum('commission_amount');
        $todayRevenue = Ride::where('status', 'completed')
            ->whereDate('completed_at', today())
            ->sum('commission_amount');

        // Recent rides
        $recentRides = Ride::with('client', 'driver')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Pending driver approvals
        $pendingDriverApprovals = DriverProfile::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Revenue chart data (last 7 days)
        $revenueChartData = Ride::where('status', 'completed')
            ->where('completed_at', '>=', now()->subDays(7))
            ->select(
                DB::raw('DATE(completed_at) as date'),
                DB::raw('SUM(commission_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalClients',
            'totalDrivers',
            'activeDrivers',
            'pendingDrivers',
            'totalRides',
            'completedRides',
            'activeRides',
            'cancelledRides',
            'totalRevenue',
            'todayRevenue',
            'recentRides',
            'pendingDriverApprovals',
            'revenueChartData'
        ));
    }
}
