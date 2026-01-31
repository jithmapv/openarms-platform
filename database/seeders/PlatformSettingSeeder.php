<?php

namespace Database\Seeders;

use App\Models\PlatformSetting;
use Illuminate\Database\Seeder;

class PlatformSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'platform_commission_percentage',
                'value' => '25.00',
                'type' => 'decimal',
                'description' => 'Platform commission percentage for new bookings',
            ],
            [
                'key' => 'platform_name',
                'value' => 'OpenArms',
                'type' => 'string',
                'description' => 'Platform name',
            ],
            [
                'key' => 'platform_email',
                'value' => 'support@openarms.com',
                'type' => 'string',
                'description' => 'Platform support email',
            ],
        ];

        foreach ($settings as $setting) {
            PlatformSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'description' => $setting['description'],
                ]
            );

            $this->command->info("✓ Created/Updated setting: {$setting['key']} = {$setting['value']}");
        }

        $this->command->info('Platform settings seeded successfully.');
    }
}
