<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['driver', 'client'])],
            
            // Driver specific fields (required only when role is driver)
            'license_number' => ['required_if:role,driver', 'string', 'unique:driver_profiles'],
            'license_expiry' => ['required_if:role,driver', 'date', 'after:today'],
            'address' => ['nullable', 'string'],
            
            // Vehicle information (required for drivers)
            'vehicle.make' => ['required_if:role,driver', 'string'],
            'vehicle.model' => ['required_if:role,driver', 'string'],
            'vehicle.year' => ['required_if:role,driver', 'string'],
            'vehicle.color' => ['required_if:role,driver', 'string'],
            'vehicle.plate_number' => ['required_if:role,driver', 'string', 'unique:vehicles'],
            'vehicle.vehicle_type' => ['required_if:role,driver', 'string'],
        ];
    }
}
