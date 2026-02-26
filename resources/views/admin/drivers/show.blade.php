@extends('layouts.admin')

@section('title', 'Driver Details')
@section('header', 'Driver Details')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">Driver Information</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500">Name</p>
                    <p class="font-semibold">{{ $driver->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-semibold">{{ $driver->user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Phone</p>
                    <p class="font-semibold">{{ $driver->user->phone }}</p>
                </div>
                <div>
                    <p class="text-gray-500">License Number</p>
                    <p class="font-semibold">{{ $driver->license_number }}</p>
                </div>
                <div>
                    <p class="text-gray-500">License Expiry</p>
                    <p class="font-semibold">{{ $driver->license_expiry->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Status</p>
                    <p class="font-semibold">{{ ucfirst($driver->status) }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Total Rides</p>
                    <p class="font-semibold">{{ $driver->total_rides }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Rating</p>
                    <p class="font-semibold">{{ number_format($driver->rating, 2) }} ⭐</p>
                </div>
            </div>

            @if($driver->rejection_reason)
                <div class="mt-4 p-4 bg-red-50 rounded">
                    <p class="text-sm font-semibold text-red-800">Rejection/Suspension Reason:</p>
                    <p class="text-sm text-red-700">{{ $driver->rejection_reason }}</p>
                </div>
            @endif
        </div>

        <!-- Vehicles -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Vehicles</h3>
            @foreach($driver->vehicles as $vehicle)
                <div class="border rounded p-4 mb-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-500 text-sm">Make & Model</p>
                            <p class="font-semibold">{{ $vehicle->make }} {{ $vehicle->model }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Year</p>
                            <p class="font-semibold">{{ $vehicle->year }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Color</p>
                            <p class="font-semibold">{{ $vehicle->color }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Plate Number</p>
                            <p class="font-semibold">{{ $vehicle->plate_number }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Type</p>
                            <p class="font-semibold">{{ ucfirst($vehicle->vehicle_type) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Actions</h3>
            <div class="space-y-2">
                @if($driver->status === 'pending')
                    <form method="POST" action="{{ route('admin.drivers.approve', $driver->id) }}">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Approve Driver
                        </button>
                    </form>
                    
                    <button onclick="document.getElementById('rejectForm').classList.toggle('hidden')" 
                            class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Reject Driver
                    </button>
                    
                    <form id="rejectForm" method="POST" action="{{ route('admin.drivers.reject', $driver->id) }}" class="hidden space-y-2">
                        @csrf
                        <textarea name="rejection_reason" placeholder="Rejection reason..." class="w-full border rounded px-3 py-2" required></textarea>
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Confirm Reject
                        </button>
                    </form>
                @elseif($driver->status === 'approved')
                    <button onclick="document.getElementById('suspendForm').classList.toggle('hidden')" 
                            class="w-full bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">
                        Suspend Driver
                    </button>
                    
                    <form id="suspendForm" method="POST" action="{{ route('admin.drivers.suspend', $driver->id) }}" class="hidden space-y-2">
                        @csrf
                        <textarea name="rejection_reason" placeholder="Suspension reason..." class="w-full border rounded px-3 py-2" required></textarea>
                        <button type="submit" class="w-full bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">
                            Confirm Suspend
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.drivers.reactivate', $driver->id) }}">
                        @csrf
                        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Reactivate Driver
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
