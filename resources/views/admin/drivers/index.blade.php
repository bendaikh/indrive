@extends('layouts.admin')

@section('title', 'Drivers')
@section('header', 'Driver Management')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="text-lg font-semibold">All Drivers</h3>
        <form method="GET" class="flex space-x-2">
            <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}" 
                   class="border rounded px-4 py-2">
            <select name="status" class="border rounded px-4 py-2">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">License</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Online</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Rides</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($drivers as $driver)
                    <tr>
                        <td class="px-6 py-4">
                            <div>
                                <div class="font-semibold">{{ $driver->user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $driver->user->email }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $driver->license_number }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                @if($driver->status === 'approved') bg-green-100 text-green-800
                                @elseif($driver->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($driver->status === 'rejected') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($driver->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $driver->is_online ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $driver->is_online ? 'Online' : 'Offline' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $driver->total_rides }}</td>
                        <td class="px-6 py-4 text-sm">{{ number_format($driver->rating, 2) }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('admin.drivers.show', $driver->id) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-6">
        {{ $drivers->links() }}
    </div>
</div>
@endsection
