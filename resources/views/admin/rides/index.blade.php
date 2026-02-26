@extends('layouts.admin')

@section('title', 'Rides')
@section('header', 'Ride Management')

@section('content')
<div class="grid grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm">Total Rides</h3>
        <p class="text-2xl font-bold">{{ number_format($totalRides) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm">Completed Rides</h3>
        <p class="text-2xl font-bold">{{ number_format($completedRides) }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm">Total Revenue</h3>
        <p class="text-2xl font-bold">${{ number_format($totalRevenue, 2) }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="text-lg font-semibold">All Rides</h3>
        <form method="GET" class="flex space-x-2">
            <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}" 
                   class="border rounded px-4 py-2">
            <select name="status" class="border rounded px-4 py-2">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="started" {{ request('status') === 'started' ? 'selected' : '' }}>Started</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Filter
            </button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Commission</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($rides as $ride)
                    <tr>
                        <td class="px-6 py-4 text-sm">#{{ $ride->id }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold">{{ $ride->client->name }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold">{{ $ride->driver ? $ride->driver->name : 'Unassigned' }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">${{ number_format($ride->final_price ?? $ride->client_offered_price, 2) }}</td>
                        <td class="px-6 py-4 text-sm">${{ number_format($ride->commission_amount ?? 0, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                @if($ride->status === 'completed') bg-green-100 text-green-800
                                @elseif($ride->status === 'cancelled') bg-red-100 text-red-800
                                @elseif($ride->status === 'started') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($ride->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $ride->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('admin.rides.show', $ride->id) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-6">
        {{ $rides->links() }}
    </div>
</div>
@endsection
