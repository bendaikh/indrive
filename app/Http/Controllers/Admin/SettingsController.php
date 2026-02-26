<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'commission_percentage' => SystemSetting::getValue('commission_percentage', 10),
            'app_name' => SystemSetting::getValue('app_name', 'InDrive Clone'),
            'support_email' => SystemSetting::getValue('support_email', 'support@indrive.com'),
            'support_phone' => SystemSetting::getValue('support_phone', '+1234567890'),
            'min_withdrawal_amount' => SystemSetting::getValue('min_withdrawal_amount', 50),
            'max_search_radius_km' => SystemSetting::getValue('max_search_radius_km', 10),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'app_name' => 'required|string|max:255',
            'support_email' => 'required|email',
            'support_phone' => 'required|string|max:20',
            'min_withdrawal_amount' => 'required|numeric|min:0',
            'max_search_radius_km' => 'required|numeric|min:1|max:100',
        ]);

        SystemSetting::setValue('commission_percentage', $request->commission_percentage, 'number', 'Commission percentage for each ride');
        SystemSetting::setValue('app_name', $request->app_name, 'string', 'Application name');
        SystemSetting::setValue('support_email', $request->support_email, 'string', 'Support email address');
        SystemSetting::setValue('support_phone', $request->support_phone, 'string', 'Support phone number');
        SystemSetting::setValue('min_withdrawal_amount', $request->min_withdrawal_amount, 'number', 'Minimum withdrawal amount');
        SystemSetting::setValue('max_search_radius_km', $request->max_search_radius_km, 'number', 'Maximum search radius in kilometers');

        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
