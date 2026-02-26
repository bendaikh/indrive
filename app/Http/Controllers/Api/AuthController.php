<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\DriverProfile;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Register a new user (driver or client)
     */
    public function register(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => true,
            ]);

            // If driver, create driver profile and vehicle
            if ($request->role === 'driver') {
                $driverProfile = DriverProfile::create([
                    'user_id' => $user->id,
                    'license_number' => $request->license_number,
                    'license_expiry' => $request->license_expiry,
                    'address' => $request->address,
                    'status' => 'pending',
                    'is_online' => false,
                    'rating' => 0,
                    'total_rides' => 0,
                ]);

                // Create vehicle
                Vehicle::create([
                    'driver_id' => $driverProfile->id,
                    'make' => $request->input('vehicle.make'),
                    'model' => $request->input('vehicle.model'),
                    'year' => $request->input('vehicle.year'),
                    'color' => $request->input('vehicle.color'),
                    'plate_number' => $request->input('vehicle.plate_number'),
                    'vehicle_type' => $request->input('vehicle.vehicle_type'),
                    'is_active' => true,
                ]);
            }

            // Generate token
            $token = $user->createToken('auth-token')->plainTextToken;

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'data' => [
                    'user' => new UserResource($user->load('driverProfile')),
                    'token' => $token,
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Login
     */
    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been deactivated',
            ], 403);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user' => new UserResource($user->load('driverProfile', 'wallet')),
                'token' => $token,
            ],
        ]);
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($request->user()->load('driverProfile', 'wallet')),
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }
}
