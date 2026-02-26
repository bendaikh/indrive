<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDriverProfileRequest;
use App\Http\Resources\DriverProfileResource;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    /**
     * Toggle driver online/offline status
     */
    public function toggleOnlineStatus(Request $request)
    {
        $user = $request->user();
        $driverProfile = $user->driverProfile;

        if (!$driverProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Driver profile not found',
            ], 404);
        }

        if (!$driverProfile->isApproved()) {
            return response()->json([
                'success' => false,
                'message' => 'Your driver profile must be approved before going online',
            ], 403);
        }

        $driverProfile->update([
            'is_online' => !$driverProfile->is_online,
        ]);

        return response()->json([
            'success' => true,
            'message' => $driverProfile->is_online ? 'You are now online' : 'You are now offline',
            'data' => new DriverProfileResource($driverProfile),
        ]);
    }

    /**
     * Update driver profile
     */
    public function updateProfile(UpdateDriverProfileRequest $request)
    {
        $user = $request->user();
        $driverProfile = $user->driverProfile;

        if (!$driverProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Driver profile not found',
            ], 404);
        }

        $driverProfile->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => new DriverProfileResource($driverProfile->load('vehicles')),
        ]);
    }

    /**
     * Get driver profile
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        $driverProfile = $user->driverProfile;

        if (!$driverProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Driver profile not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new DriverProfileResource($driverProfile->load('vehicles', 'activeVehicle')),
        ]);
    }

    /**
     * Get driver statistics
     */
    public function statistics(Request $request)
    {
        $user = $request->user();
        $driverProfile = $user->driverProfile;

        if (!$driverProfile) {
            return response()->json([
                'success' => false,
                'message' => 'Driver profile not found',
            ], 404);
        }

        $totalRides = $driverProfile->total_rides;
        $completedRides = $user->driverRides()->where('status', 'completed')->count();
        $cancelledRides = $user->driverRides()->where('status', 'cancelled')->count();
        $totalEarnings = $user->wallet ? $user->wallet->total_earned : 0;
        $currentBalance = $user->wallet ? $user->wallet->balance : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'total_rides' => $totalRides,
                'completed_rides' => $completedRides,
                'cancelled_rides' => $cancelledRides,
                'rating' => (float) $driverProfile->rating,
                'total_earnings' => (float) $totalEarnings,
                'current_balance' => (float) $currentBalance,
                'is_online' => $driverProfile->is_online,
                'status' => $driverProfile->status,
            ],
        ]);
    }
}
