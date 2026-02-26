<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DriverProfile extends Model
{
    protected $fillable = [
        'user_id',
        'license_number',
        'license_photo',
        'license_expiry',
        'address',
        'status',
        'rejection_reason',
        'is_online',
        'rating',
        'total_rides',
        'approved_at',
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'is_online' => 'boolean',
        'rating' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /**
     * Check if driver is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if driver is online
     */
    public function isOnline(): bool
    {
        return $this->is_online && $this->isApproved();
    }

    /**
     * User relationship
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vehicles relationship
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'driver_id');
    }

    /**
     * Active vehicle
     */
    public function activeVehicle()
    {
        return $this->hasOne(Vehicle::class, 'driver_id')->where('is_active', true);
    }
}

