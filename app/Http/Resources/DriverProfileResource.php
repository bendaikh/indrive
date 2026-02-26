<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DriverProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'license_number' => $this->license_number,
            'license_photo' => $this->license_photo,
            'license_expiry' => $this->license_expiry?->toDateString(),
            'address' => $this->address,
            'status' => $this->status,
            'rejection_reason' => $this->rejection_reason,
            'is_online' => $this->is_online,
            'rating' => (float) $this->rating,
            'total_rides' => $this->total_rides,
            'approved_at' => $this->approved_at?->toISOString(),
            'vehicles' => VehicleResource::collection($this->whenLoaded('vehicles')),
            'active_vehicle' => new VehicleResource($this->whenLoaded('activeVehicle')),
        ];
    }
}
