<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RideResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'driver_id' => $this->driver_id,
            'pickup' => [
                'latitude' => (float) $this->pickup_latitude,
                'longitude' => (float) $this->pickup_longitude,
                'address' => $this->pickup_address,
            ],
            'dropoff' => [
                'latitude' => (float) $this->dropoff_latitude,
                'longitude' => (float) $this->dropoff_longitude,
                'address' => $this->dropoff_address,
            ],
            'pricing' => [
                'client_offered_price' => (float) $this->client_offered_price,
                'final_price' => $this->final_price ? (float) $this->final_price : null,
                'commission_amount' => $this->commission_amount ? (float) $this->commission_amount : null,
                'commission_percentage' => $this->commission_percentage ? (float) $this->commission_percentage : null,
            ],
            'distance_km' => $this->distance_km ? (float) $this->distance_km : null,
            'estimated_duration_minutes' => $this->estimated_duration_minutes,
            'status' => $this->status,
            'cancellation_reason' => $this->cancellation_reason,
            'cancelled_by' => $this->cancelled_by,
            'accepted_at' => $this->accepted_at?->toISOString(),
            'started_at' => $this->started_at?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),
            'cancelled_at' => $this->cancelled_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'client' => new UserResource($this->whenLoaded('client')),
            'driver' => new UserResource($this->whenLoaded('driver')),
        ];
    }
}
