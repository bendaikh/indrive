@extends('layouts.admin')

@section('title', 'Settings')
@section('header', 'System Settings')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold">Application Settings</h3>
    </div>
    <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Commission Percentage -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Commission Percentage (%)
                </label>
                <input type="number" name="commission_percentage" step="0.01" min="0" max="100"
                       value="{{ $settings['commission_percentage'] }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
                <p class="text-xs text-gray-500 mt-1">The percentage of each ride taken as commission</p>
            </div>

            <!-- App Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Application Name
                </label>
                <input type="text" name="app_name"
                       value="{{ $settings['app_name'] }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Support Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Support Email
                </label>
                <input type="email" name="support_email"
                       value="{{ $settings['support_email'] }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Support Phone -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Support Phone
                </label>
                <input type="text" name="support_phone"
                       value="{{ $settings['support_phone'] }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Min Withdrawal Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Minimum Withdrawal Amount ($)
                </label>
                <input type="number" name="min_withdrawal_amount" step="0.01" min="0"
                       value="{{ $settings['min_withdrawal_amount'] }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>

            <!-- Max Search Radius -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Maximum Search Radius (km)
                </label>
                <input type="number" name="max_search_radius_km" step="1" min="1" max="100"
                       value="{{ $settings['max_search_radius_km'] }}"
                       class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       required>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded hover:bg-indigo-700 font-semibold">
                Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
