@extends('layouts.admin')

@section('title', 'User Details')
@section('header', 'User Details')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-4">{{ $user->name }}</h3>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-gray-500">Email</p>
            <p class="font-semibold">{{ $user->email }}</p>
        </div>
        <div>
            <p class="text-gray-500">Phone</p>
            <p class="font-semibold">{{ $user->phone }}</p>
        </div>
        <div>
            <p class="text-gray-500">Role</p>
            <p class="font-semibold">{{ ucfirst($user->role) }}</p>
        </div>
        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-semibold {{ $user->is_active ? 'text-green-600' : 'text-red-600' }}">
                {{ $user->is_active ? 'Active' : 'Inactive' }}
            </p>
        </div>
        <div>
            <p class="text-gray-500">Joined</p>
            <p class="font-semibold">{{ $user->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="flex space-x-4">
        <form method="POST" action="{{ route('admin.users.toggle-status', $user->id) }}">
            @csrf
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                {{ $user->is_active ? 'Deactivate' : 'Activate' }} User
            </button>
        </form>
        
        @if(!$user->isAdmin())
            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Delete User
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
