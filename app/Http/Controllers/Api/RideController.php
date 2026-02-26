<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateRideRequest;
use App\Http\Resources\RideResource;
use App\Models\Ride;
use App\Services\RideService;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function __construct(
        protected RideService $rideService
    ) {}

    /**
     * Create a new ride request (Client)
     */
    public function store(CreateRideRequest $request)
    {
        try {
            $ride = $this->rideService->createRide($request->user(), $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Ride request created successfully',
                'data' => new RideResource($ride),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ride request',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available rides for drivers (pending rides)
     */
    public function available(Request $request)
    {
        $rides = Ride::where('status', 'pending')
            ->with('client')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => RideResource::collection($rides),
            'meta' => [
                'current_page' => $rides->currentPage(),
                'last_page' => $rides->lastPage(),
                'per_page' => $rides->perPage(),
                'total' => $rides->total(),
            ],
        ]);
    }

    /**
     * Accept a ride (Driver)
     */
    public function accept(Request $request, Ride $ride)
    {
        try {
            $ride = $this->rideService->acceptRide($ride, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Ride accepted successfully',
                'data' => new RideResource($ride->load('client')),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Start a ride (Driver)
     */
    public function start(Request $request, Ride $ride)
    {
        try {
            $ride = $this->rideService->startRide($ride, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Ride started successfully',
                'data' => new RideResource($ride->load('client')),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Complete a ride (Driver)
     */
    public function complete(Request $request, Ride $ride)
    {
        $request->validate([
            'final_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $ride = $this->rideService->completeRide(
                $ride,
                $request->user(),
                $request->input('final_price')
            );

            return response()->json([
                'success' => true,
                'message' => 'Ride completed successfully',
                'data' => new RideResource($ride->load('client')),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Cancel a ride
     */
    public function cancel(Request $request, Ride $ride)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        try {
            $ride = $this->rideService->cancelRide(
                $ride,
                $request->user(),
                $request->input('reason')
            );

            return response()->json([
                'success' => true,
                'message' => 'Ride cancelled successfully',
                'data' => new RideResource($ride),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get ride details
     */
    public function show(Ride $ride)
    {
        return response()->json([
            'success' => true,
            'data' => new RideResource($ride->load('client', 'driver')),
        ]);
    }

    /**
     * Get user's rides history
     */
    public function myRides(Request $request)
    {
        $user = $request->user();
        
        $query = Ride::query();
        
        if ($user->isClient()) {
            $query->where('client_id', $user->id);
        } elseif ($user->isDriver()) {
            $query->where('driver_id', $user->id);
        }

        $rides = $query->with('client', 'driver')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => RideResource::collection($rides),
            'meta' => [
                'current_page' => $rides->currentPage(),
                'last_page' => $rides->lastPage(),
                'per_page' => $rides->perPage(),
                'total' => $rides->total(),
            ],
        ]);
    }

    /**
     * Get driver's active ride
     */
    public function activeRide(Request $request)
    {
        $user = $request->user();
        
        $ride = Ride::where('driver_id', $user->id)
            ->whereIn('status', ['accepted', 'started'])
            ->with('client')
            ->first();

        if (!$ride) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'No active ride',
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new RideResource($ride),
        ]);
    }
}
