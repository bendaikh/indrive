<?php

namespace App\Services;

use App\Models\Ride;
use App\Models\User;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;
use Exception;

class RideService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Create a new ride request
     */
    public function createRide(User $client, array $data): Ride
    {
        return Ride::create([
            'client_id' => $client->id,
            'pickup_latitude' => $data['pickup_latitude'],
            'pickup_longitude' => $data['pickup_longitude'],
            'pickup_address' => $data['pickup_address'],
            'dropoff_latitude' => $data['dropoff_latitude'],
            'dropoff_longitude' => $data['dropoff_longitude'],
            'dropoff_address' => $data['dropoff_address'],
            'client_offered_price' => $data['client_offered_price'],
            'distance_km' => $data['distance_km'] ?? null,
            'estimated_duration_minutes' => $data['estimated_duration_minutes'] ?? null,
            'status' => 'pending',
        ]);
    }

    /**
     * Accept a ride
     */
    public function acceptRide(Ride $ride, User $driver): Ride
    {
        if ($ride->status !== 'pending') {
            throw new Exception('This ride is no longer available.');
        }

        if (!$driver->isDriver()) {
            throw new Exception('Only drivers can accept rides.');
        }

        $driverProfile = $driver->driverProfile;

        if (!$driverProfile || !$driverProfile->isApproved()) {
            throw new Exception('Your driver profile is not approved.');
        }

        if (!$driverProfile->isOnline()) {
            throw new Exception('You must be online to accept rides.');
        }

        $ride->update([
            'driver_id' => $driver->id,
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        return $ride->fresh();
    }

    /**
     * Start a ride
     */
    public function startRide(Ride $ride, User $driver): Ride
    {
        if ($ride->driver_id !== $driver->id) {
            throw new Exception('You are not assigned to this ride.');
        }

        if ($ride->status !== 'accepted') {
            throw new Exception('This ride cannot be started.');
        }

        $ride->update([
            'status' => 'started',
            'started_at' => now(),
        ]);

        return $ride->fresh();
    }

    /**
     * Complete a ride
     */
    public function completeRide(Ride $ride, User $driver, ?float $finalPrice = null): Ride
    {
        if ($ride->driver_id !== $driver->id) {
            throw new Exception('You are not assigned to this ride.');
        }

        if ($ride->status !== 'started') {
            throw new Exception('This ride has not been started yet.');
        }

        DB::beginTransaction();

        try {
            // Calculate commission
            $commissionPercentage = SystemSetting::getValue('commission_percentage', 10);
            $price = $finalPrice ?? $ride->client_offered_price;
            $commissionAmount = ($price * $commissionPercentage) / 100;
            $driverEarnings = $price - $commissionAmount;

            // Update ride
            $ride->update([
                'status' => 'completed',
                'completed_at' => now(),
                'final_price' => $price,
                'commission_percentage' => $commissionPercentage,
                'commission_amount' => $commissionAmount,
            ]);

            // Credit driver wallet
            $this->walletService->creditWallet(
                $driver,
                $driverEarnings,
                'ride_earnings',
                "Earnings from ride #{$ride->id}",
                $ride->id
            );

            // Update driver stats
            $driverProfile = $driver->driverProfile;
            $driverProfile->increment('total_rides');

            DB::commit();

            return $ride->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Cancel a ride
     */
    public function cancelRide(Ride $ride, User $user, string $reason): Ride
    {
        if (!in_array($ride->status, ['pending', 'accepted'])) {
            throw new Exception('This ride cannot be cancelled.');
        }

        $cancelledBy = 'admin';
        if ($user->id === $ride->client_id) {
            $cancelledBy = 'client';
        } elseif ($user->id === $ride->driver_id) {
            $cancelledBy = 'driver';
        }

        $ride->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
            'cancelled_by' => $cancelledBy,
        ]);

        return $ride->fresh();
    }

    /**
     * Get available online drivers
     */
    public function getAvailableDrivers(float $pickupLat, float $pickupLng, int $radius = 10)
    {
        // This is a simplified version. In production, you'd use geospatial queries
        // or a service like Google Maps API to find nearby drivers
        return User::where('role', 'driver')
            ->where('is_active', true)
            ->whereHas('driverProfile', function ($query) {
                $query->where('is_online', true)
                    ->where('status', 'approved');
            })
            ->with('driverProfile', 'driverProfile.activeVehicle')
            ->get();
    }
}
