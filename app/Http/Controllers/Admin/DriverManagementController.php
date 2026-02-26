<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DriverProfile;
use Illuminate\Http\Request;

class DriverManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = DriverProfile::with('user', 'vehicles');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $drivers = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.drivers.index', compact('drivers'));
    }

    public function show(DriverProfile $driver)
    {
        $driver->load('user', 'vehicles', 'user.driverRides', 'user.wallet');
        
        return view('admin.drivers.show', compact('driver'));
    }

    public function approve(DriverProfile $driver)
    {
        if ($driver->status !== 'pending') {
            return redirect()->back()->with('error', 'Driver is not pending approval');
        }

        $driver->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Driver approved successfully');
    }

    public function reject(Request $request, DriverProfile $driver)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $driver->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->back()->with('success', 'Driver rejected');
    }

    public function suspend(Request $request, DriverProfile $driver)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $driver->update([
            'status' => 'suspended',
            'rejection_reason' => $request->rejection_reason,
            'is_online' => false,
        ]);

        return redirect()->back()->with('success', 'Driver suspended');
    }

    public function reactivate(DriverProfile $driver)
    {
        $driver->update([
            'status' => 'approved',
            'rejection_reason' => null,
        ]);

        return redirect()->back()->with('success', 'Driver reactivated successfully');
    }
}
