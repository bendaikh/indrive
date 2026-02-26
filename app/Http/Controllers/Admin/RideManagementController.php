<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use Illuminate\Http\Request;

class RideManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Ride::with('client', 'driver');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('pickup_address', 'like', "%{$search}%")
                  ->orWhere('dropoff_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $rides = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $totalRides = Ride::count();
        $completedRides = Ride::where('status', 'completed')->count();
        $totalRevenue = Ride::where('status', 'completed')->sum('commission_amount');

        return view('admin.rides.index', compact('rides', 'totalRides', 'completedRides', 'totalRevenue'));
    }

    public function show(Ride $ride)
    {
        $ride->load('client', 'driver', 'transactions');
        
        return view('admin.rides.show', compact('ride'));
    }
}
