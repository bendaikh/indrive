<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'profile_photo' => $this->profile_photo,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toISOString(),
            'driver_profile' => new DriverProfileResource($this->whenLoaded('driverProfile')),
            'wallet' => new WalletResource($this->whenLoaded('wallet')),
        ];
    }
}
