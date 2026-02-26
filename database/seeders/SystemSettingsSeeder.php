<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'commission_percentage',
                'value' => '10',
                'type' => 'number',
                'description' => 'Commission percentage for each ride',
            ],
            [
                'key' => 'app_name',
                'value' => 'InDrive Clone',
                'type' => 'string',
                'description' => 'Application name',
            ],
            [
                'key' => 'support_email',
                'value' => 'support@indrive.com',
                'type' => 'string',
                'description' => 'Support email address',
            ],
            [
                'key' => 'support_phone',
                'value' => '+1234567890',
                'type' => 'string',
                'description' => 'Support phone number',
            ],
            [
                'key' => 'min_withdrawal_amount',
                'value' => '50',
                'type' => 'number',
                'description' => 'Minimum withdrawal amount',
            ],
            [
                'key' => 'max_search_radius_km',
                'value' => '10',
                'type' => 'number',
                'description' => 'Maximum search radius in kilometers',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        echo "System settings seeded successfully!\n";
    }
}
