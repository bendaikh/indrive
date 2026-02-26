@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <!-- Total Users -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-users text-blue-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm">Total Users</h3>
                <p class="text-2xl font-bold">{{ number_format($totalUsers) }}</p>
            </div>
        </div>
    </div>

    <!-- Total Drivers -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-car text-green-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm">Total Drivers</h3>
                <p class="text-2xl font-bold">{{ number_format($totalDrivers) }}</p>
                <p class="text-xs text-gray-500">{{ $activeDrivers }} online</p>
            </div>
        </div>
    </div>

    <!-- Total Rides -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-route text-purple-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm">Total Rides</h3>
                <p class="text-2xl font-bold">{{ number_format($totalRides) }}</p>
                <p class="text-xs text-gray-500">{{ $completedRides }} completed</p>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-dollar-sign text-yellow-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-gray-500 text-sm">Total Revenue</h3>
                <p class="text-2xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
                <p class="text-xs text-gray-500">Today: ${{ number_format($todayRevenue, 2) }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Pending Driver Approvals -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Pending Driver Approvals</h3>
        </div>
        <div class="p-6">
            @if($pendingDriverApprovals->count() > 0)
                <div class="space-y-4">
                    @foreach($pendingDriverApprovals as $profile)
                        <div class="flex items-center justify-between border-b pb-4">
                            <div>
                                <p class="font-semibold">{{ $profile->user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $profile->user->email }}</p>
                            </div>
                            <a href="{{ route('admin.drivers.show', $profile->id) }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                Review
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No pending approvals</p>
            @endif
        </div>
    </div>

    <!-- Recent Rides -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Recent Rides</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($recentRides as $ride)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div>
                            <p class="font-semibold">Ride #{{ $ride->id }}</p>
                            <p class="text-sm text-gray-500">{{ $ride->client->name }} → {{ $ride->driver ? $ride->driver->name : 'Unassigned' }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($ride->status === 'completed') bg-green-100 text-green-800
                            @elseif($ride->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($ride->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
