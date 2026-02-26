@extends('layouts.admin')

@section('title', 'Ride Details')
@section('header', 'Ride Details')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-6">Ride #{{ $ride->id }}</h3>
    
    <div class="grid grid-cols-2 gap-6 mb-6">
        <div>
            <h4 class="font-semibold text-gray-700 mb-2">Client Information</h4>
            <p><strong>Name:</strong> {{ $ride->client->name }}</p>
            <p><strong>Email:</strong> {{ $ride->client->email }}</p>
            <p><strong>Phone:</strong> {{ $ride->client->phone }}</p>
        </div>
        <div>
            <h4 class="font-semibold text-gray-700 mb-2">Driver Information</h4>
            @if($ride->driver)
                <p><strong>Name:</strong> {{ $ride->driver->name }}</p>
                <p><strong>Email:</strong> {{ $ride->driver->email }}</p>
                <p><strong>Phone:</strong> {{ $ride->driver->phone }}</p>
            @else
                <p class="text-gray-500">No driver assigned</p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-6">
        <div>
            <h4 class="font-semibold text-gray-700 mb-2">Pickup Location</h4>
            <p>{{ $ride->pickup_address }}</p>
            <p class="text-sm text-gray-500">{{ $ride->pickup_latitude }}, {{ $ride->pickup_longitude }}</p>
        </div>
        <div>
            <h4 class="font-semibold text-gray-700 mb-2">Dropoff Location</h4>
            <p>{{ $ride->dropoff_address }}</p>
            <p class="text-sm text-gray-500">{{ $ride->dropoff_latitude }}, {{ $ride->dropoff_longitude }}</p>
        </div>
    </div>

    <div class="grid grid-cols-4 gap-4 mb-6">
        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-semibold">{{ ucfirst($ride->status) }}</p>
        </div>
        <div>
            <p class="text-gray-500">Offered Price</p>
            <p class="font-semibold">${{ number_format($ride->client_offered_price, 2) }}</p>
        </div>
        @if($ride->final_price)
            <div>
                <p class="text-gray-500">Final Price</p>
                <p class="font-semibold">${{ number_format($ride->final_price, 2) }}</p>
            </div>
            <div>
                <p class="text-gray-500">Commission</p>
                <p class="font-semibold">${{ number_format($ride->commission_amount, 2) }}</p>
            </div>
        @endif
    </div>

    @if($ride->cancellation_reason)
        <div class="p-4 bg-red-50 rounded mb-6">
            <p class="font-semibold text-red-800">Cancellation Reason:</p>
            <p class="text-red-700">{{ $ride->cancellation_reason }}</p>
            <p class="text-sm text-red-600">Cancelled by: {{ ucfirst($ride->cancelled_by) }}</p>
        </div>
    @endif
</div>
@endsection
