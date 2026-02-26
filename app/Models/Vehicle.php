<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    protected $fillable = [
        'driver_id',
        'make',
        'model',
        'year',
        'color',
        'plate_number',
        'vehicle_type',
        'vehicle_photo',
        'insurance_number',
        'insurance_expiry',
        'is_active',
    ];

    protected $casts = [
        'insurance_expiry' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Driver relationship
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(DriverProfile::class, 'driver_id');
    }
}

